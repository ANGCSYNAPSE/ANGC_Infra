<?php namespace App\Controllers;

use App\Models\RegistryDateModel;
use CodeIgniter\I18n\Time;
use CodeIgniter\Exceptions\PageNotFoundException;

class RegistryController extends BaseController
{
    protected $registryDateModel;

    public function __construct()
    {
        $this->registryDateModel = new RegistryDateModel();
        $this->session = \Config\Services::session();
        $this->db = \Config\Database::connect();
    }

    /**
     * Calculates statistics for the Dashboard Overview Card.
     * This method aggregates data from the registry_bookings table.
     * * @param int|null $userId Filter by user ID if not admin
     * @return array
     */
    public function getDashboardStats($userId = null)
    {
        $builder = $this->db->table('registry_bookings');

        if ($userId) {
            $builder->where('user_id', $userId);
        }

        // Registry Received: Total bookings that are not cancelled
        $received = (clone $builder)->where('status !=', 'Cancelled')->countAllResults();

        // Registry Delivered: Bookings processed successfully
        $delivered = (clone $builder)->where('status', 'Processed')->countAllResults();

        // Delivery Pending: Bookings waiting for approval
        $pending = (clone $builder)->where('status', 'Pending')->countAllResults();

        /**
         * Note: 'Scanned' and 'Uploaded' are placeholder metrics.
         * In a production environment, these would be linked to document attachment flags.
         */
        return [
            'received'  => $received,
            'scanned'   => 0,
            'uploaded'  => 0,
            'delivered' => $delivered,
            'pending'   => $pending
        ];
    }

    /**
     * Displays the Calendar for the current month (initial load).
     */
    public function calendar()
    {
        $now = Time::now('Asia/Kolkata');
        return $this->showCalendar($now->getYear(), $now->getMonth());
    }

    /**
     * Displays the Calendar for the next month (from navigation).
     */
    public function nextMonthCalendar($year, $month)
    {
        // Ensure parameters are valid numbers (safety check)
        if (!is_numeric($year) || !is_numeric($month)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Invalid date parameters.');
        }

        // Create the date object for the current month
        $targetMonth = Time::create((int)$year, (int)$month, 1, 0, 0, 0, 'Asia/Kolkata');
        $nextMonthObj = $targetMonth->addMonths(1);

        return $this->showCalendar($nextMonthObj->getYear(), $nextMonthObj->getMonth());
    }

    /**
     * Displays the Calendar for the previous month (from navigation).
     */
    public function previousMonthCalendar($year, $month)
    {
        // Ensure parameters are valid numbers (safety check)
        if (!is_numeric($year) || !is_numeric($month)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Invalid date parameters.');
        }

        // Create the date object for the current month
        $targetMonth = Time::create((int)$year, (int)$month, 1, 0, 0, 0, 'Asia/Kolkata');
        $prevMonthObj = $targetMonth->subMonths(1);

        return $this->showCalendar($prevMonthObj->getYear(), $prevMonthObj->getMonth());
    }

    /**
     * Core method to display the calendar view for a specific month/year.
     */
    /**
     * A booking still 'Pending' after its date has passed can no longer be
     * approved on that date — flag it 'Missed' so it surfaces for rescheduling.
     * Run lazily whenever the calendar / missed grid is loaded (no cron needed).
     */
    private function markPastPendingMissed(): void
    {
        $this->db->query("UPDATE registry_bookings SET status = 'Missed', updated_at = NOW() WHERE status = 'Pending' AND booking_date < CURDATE()");
    }

    private function showCalendar($year, $month)
    {
        $this->markPastPendingMissed();

        // 1. Determine current month/year for calendar display
        $now = Time::now('Asia/Kolkata');
        $currentMonth = $month;
        $currentYear = $year;

        // Create the target month start date object
        $targetMonth = Time::create($currentYear, $currentMonth, 1, 0, 0, 0, 'Asia/Kolkata');
        $today = $now->toDateString();
        $daysInMonth = (int)$targetMonth->format('t');
        $firstDayOfMonth = (int)$targetMonth->format('N');

        // 2. Calculate previous/next month details using CI's Time helper
        $prevMonthObj = (clone $targetMonth)->subMonths(1);
        $nextMonthObj = (clone $targetMonth)->addMonths(1);

        // 3. Fetch available dates for the target month
        $startDay = $targetMonth->toDateString();
        $endDay = (clone $targetMonth)->addMonths(1)->subDays(1)->toDateString();

        // Registry calendars are PER PROJECT — each project sets its own dates
        // and slots, and a slot belongs to exactly one project. The tabs pick
        // the VIEW: a project's tab shows and edits that project's calendar;
        // "All Projects" (scope null) is a read-only overview of every
        // project's slots for the month — it has no slots of its own. Clicking
        // a date there opens the dialog, where the project is chosen.
        // (It used to fall back to the first project, so the default screen
        // edited HYBRID FARMIN while presenting itself as the default.)
        $scope             = new \App\Services\ProjectScopeService();
        $calendarProjectId = $scope->resolve();
        $isOverview        = $calendarProjectId === null;

        if ($isOverview) {
            $availableDates = $this->overviewAsAvailability(
                $this->registryDateModel->getMonthlyOverview($startDay, $endDay),
                $scope
            );
        } else {
            $availableDates = $this->registryDateModel->getMonthlyAvailability($startDay, $endDay, $calendarProjectId);
        }

        // --- NEW LOGIC: Fetch existing bookings to flag booked slots in admin calendar ---
        // A project's view marks only ITS bookings as taken — another project's
        // booking at the same time is at a different office.
        $db = \Config\Database::connect();
        $bookedQuery = $db->table('registry_bookings')
                               ->where('booking_date >=', $startDay)
                               ->where('booking_date <=', $endDay)
                               ->whereIn('status', ['Pending', 'Confirmed', 'Processed']);
        if (!$isOverview) {
            $bookedQuery->where('project_id', $calendarProjectId);
        }
        $existingBookings = $bookedQuery->get()->getResultArray();

        $bookedLookup = [];
        foreach ($existingBookings as $booking) {
            $bookedLookup[$booking['booking_date']][$booking['booking_time']] = true;
        }
        // ---------------------------------------------------------------------------------
        $db = \Config\Database::connect();
        $monthBookings = $db->table('registry_bookings')
            ->select('registry_bookings.*, users.first_name, users.last_name, users.email, users.mobile, users.ref_code, payments.status as payment_status, payments.transaction_id, payments.sold_units, payments.amount_billed, payments.amount_paid, payments.balance, payments.payment_method, payments.payment_date, payments.broker_investor')
            ->join('users', 'users.id = registry_bookings.user_id', 'left')
            ->join('payments', 'payments.id_user = registry_bookings.user_id', 'left') // Adjust join condition as per your schema
            ->where('booking_date >=', $startDay)
            ->where('booking_date <=', $endDay)
            ->orderBy('booking_date', 'ASC')
            ->orderBy('booking_time', 'ASC')
            ->get()->getResultArray();

        // --- NEW LOGIC: Fetch future available dates for reschedule modal ---
        // Keyed by PROJECT then date, for every project that has a booking on
        // screen — so rescheduling offers only the dates that project has.
        $futureDatesMap = $this->registryDateModel->futureDatesByProject(
            array_map(static fn ($b) => (int) ($b['project_id'] ?? 0), $monthBookings),
            $today
        );
        // --------------------------------------------------------------------

        // 4. Prepare data for the view
        $data = [
            'title' => 'Land Registry Availability Calendar',
            'calendar' => $this->generateCalendarHtml($targetMonth, $availableDates, $today, $daysInMonth, $firstDayOfMonth, $bookedLookup),
            'currentMonthName' => $targetMonth->format('F Y'),

            // Pass correct Month/Year for navigation links
            // We pass the CURRENT year/month for the buttons to calculate the NEXT/PREV month
            'prevMonth' => (int)$targetMonth->getMonth(), // Month being viewed
            'prevYear' => (int)$targetMonth->getYear(),   // Year being viewed
            'nextMonth' => (int)$targetMonth->getMonth(), // Month being viewed
            'nextYear' => (int)$targetMonth->getYear(),   // Year being viewed
            'availableDatesForReschedule' => json_encode($futureDatesMap),
        ];
        // Which project's calendar is on screen, plus the switcher.
        $scopeData = $scope->viewData();
        $scopeData['projectScope']     = $calendarProjectId;
        $scopeData['projectScopeName'] = $scope->nameOf($calendarProjectId);
        $data = array_merge($data, $scopeData);
        $data['calendarProjectId']   = $calendarProjectId;
        $data['calendarProjectName'] = $scope->nameOf($calendarProjectId);
        $data['monthBookings'] = $monthBookings;

        return view('registry/calendar', $data);
    }

    /**
     * Folds the "All Projects" overview into the per-date shape the grid
     * renders: one synthetic record per date carrying the union of every
     * project's slots plus a per-project breakdown for the badge.
     *
     * @param array<string, array<int, array>> $overview from getMonthlyOverview()
     * @return array<string, array>
     */
    private function overviewAsAvailability(array $overview, \App\Services\ProjectScopeService $scope): array
    {
        $out = [];
        foreach ($overview as $date => $byProject) {
            $union    = [];
            $projects = [];
            foreach ($byProject as $pid => $row) {
                $slots = json_decode((string) ($row['time_slots'] ?? '[]'), true);
                $slots = is_array($slots) ? array_values($slots) : [];
                if ($slots === []) {
                    continue;
                }
                $union          = array_merge($union, $slots);
                $projects[$pid] = ['name' => $scope->nameOf($pid), 'count' => count($slots)];
            }
            if ($projects === []) {
                continue;
            }
            $union = array_values(array_unique($union));
            sort($union);
            $out[$date] = [
                'available_date' => $date,
                'is_available'   => 1,
                'time_slots'     => json_encode($union),
                'projects'       => $projects,
            ];
        }

        return $out;
    }

    /**
     * The slots one project has on one date — for the dialog's project
     * dropdown, so switching project re-loads what that project has.
     *
     * Route (GET, AJAX): registry/slots-for?date=YYYY-MM-DD&project_id=N
     * `source` is 'own' when the project has a row for the date, else 'none'.
     */
    public function slotsFor()
    {
        $date      = trim((string) $this->request->getGet('date'));
        $projectId = (int) $this->request->getGet('project_id');
        if ($date === '' || !strtotime($date)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid date.']);
        }
        if ($projectId <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Choose a project first.']);
        }

        $row = $this->registryDateModel
            ->where('available_date', $date)
            ->where('project_id', $projectId)
            ->first();

        $source = $row ? 'own' : 'none';
        $slots  = $row && (int) ($row['is_available'] ?? 0) === 1
            ? (json_decode((string) ($row['time_slots'] ?? '[]'), true) ?: [])
            : [];

        return $this->response->setJSON(['success' => true, 'slots' => array_values($slots), 'source' => $source]);
    }

    /**
     * Handles AJAX request to toggle the availability of a specific date and its time slots.
     */

    public function toggleAvailability()
    {
        if (!$this->request->isAJAX()) {
            throw new PageNotFoundException(); // Use a proper exception or status code
        }

        $dateString = $this->request->getPost('date'); // YYYY-MM-DD
        $status = $this->request->getPost('is_available'); // 1 (available) or 0 (remove)
        $slots = $this->request->getPost('slots'); // Array of selected time slots (e.g. ['10:00', '14:30'])

        $today = Time::now('Asia/Kolkata')->toDateString();

        if (empty($dateString) || strtotime($dateString) < strtotime($today)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Cannot modify past or invalid dates.']);
        }

        // Which project's calendar is being edited. Calendars are per project,
        // so the same date may exist once per project — the lookup and the
        // insert must both carry it, or one project's edit would overwrite
        // another's slots for that day.
        //
        // The dialog SAYS which project it is editing and sends that with the
        // save. When it does, that wins: the row must land where the dialog
        // told the admin it would, whatever the session scope holds. The
        // session is the fallback for callers that send nothing. A slot with
        // no project is refused — "All Projects" is a view, not a calendar.
        if ($this->request->getPost('project_id') !== null) {
            $calendarProjectId = (int) $this->request->getPost('project_id');
        } else {
            $calendarProjectId = (int) ((new \App\Services\ProjectScopeService())->resolve() ?? 0);
        }
        if ($calendarProjectId <= 0) {
            return $this->response->setJSON([
                'success'  => false,
                'message'  => 'Choose the project these slots are for. Registry slots belong to a project, not to "All Projects".',
                'csrfHash' => csrf_hash(),
            ]);
        }

        $dateRecord = $this->registryDateModel
            ->where('available_date', $dateString)
            ->where('project_id', $calendarProjectId)
            ->first();

        $message = '';
        $success = false;

        if ($status == 1 && !empty($slots)) {
            // Mark as available (CREATE/UPDATE) with time slots
            // Encode the array of times to JSON to store in the database
            $slotsJson = json_encode($slots);

            $data = [
                'project_id'     => $calendarProjectId,
                'available_date' => $dateString,
                'is_available' => 1,
                'process_name' => 'Land Registry',
                'time_slots' => $slotsJson // Save the slots into the new DB column
            ];

            // FIXED: Added protect(false) to bypass the $allowedFields array restriction in your RegistryDateModel
            if ($dateRecord) {
                $this->registryDateModel->protect(false)->update($dateRecord['id'], $data);
                $message = count($slots) . ' slots updated successfully.';
            } else {
                $this->registryDateModel->protect(false)->insert($data);
                $message = count($slots) . ' slots created successfully.';
            }
            $success = true;
        } else {
            // Remove availability (DELETE) - If they removed all slots, we mark it unavailable
            if ($dateRecord) {
                $this->registryDateModel->delete($dateRecord['id']);
                $message = 'All slots removed. Date marked unavailable.';
            } else {
                 $message = 'No changes made.';
            }
            $success = true;
        }

        return $this->response->setJSON([
            'success'  => $success,
            'message'  => $message,
            'csrfHash' => csrf_hash()
        ]);
    }

    /**
     * Generates the HTML table for the calendar view (Refactored to accept day count).
     */
    private function generateCalendarHtml(Time $targetMonth, array $availableDates, string $today, int $daysInMonth, int $firstDayOfMonth, array $bookedLookup = []): string
    {
        $date = 1;
        $calendar = '';

        // Start table structure
        $calendar .= '<table class="table table-bordered table-calendar text-center">';
        $calendar .= '<thead><tr class="table-dark"><th>Mon</th><th>Tue</th><th>Wed</th><th>Thu</th><th>Fri</th><th>Sat</th><th>Sun</th></tr></thead>';
        $calendar .= '<tbody><tr>';

        // Fill leading empty cells
        for ($i = 1; $i < $firstDayOfMonth; $i++) {
            $calendar .= '<td class="bg-light-subtle text-muted"></td>';
        }

        // Output days
        while ($date <= $daysInMonth) {
            // Check if we need to start a new week row
            if (($date + $firstDayOfMonth - 1) % 7 === 1 && $date > 1) {
                $calendar .= '</tr><tr>';
            }

            $currentDateStr = $targetMonth->format('Y-m-') . str_pad($date, 2, '0', STR_PAD_LEFT);
            $isPast = strtotime($currentDateStr) < strtotime($today);
            $record = $availableDates[$currentDateStr] ?? null;
            $isAvailable = $record && $record['is_available'];

            // Extract slots from database record (ensure it defaults to empty array)
            $slotsJson = ($isAvailable && isset($record['time_slots'])) ? $record['time_slots'] : '[]';
            $rawSlots = json_decode($slotsJson, true) ?? [];
            $slotCount = count($rawSlots);

            // --- NEW: Process slots to include booked status ---
            $processedSlots = [];
            foreach ($rawSlots as $time) {
                $isBooked = isset($bookedLookup[$currentDateStr][$time]);
                $processedSlots[] = [
                    'time'   => $time,
                    'booked' => $isBooked
                ];
            }

            // --- CRITICAL FIX: Logic for Past Dates & Time Slots ---
            $cellClass = 'day-cell';
            $statusBadge = '';
            $cellDataAttr = '';

            if ($isPast) {
                // If the date is in the past, check if it was marked as available (Completed)
                if ($isAvailable) {
                    $cellClass .= ' bg-warning text-dark past-available-date'; // Yellow/Orange
                    $statusBadge = '<small class="badge bg-dark text-white">COMPLETED</small>';
                } else {
                    // Past date that was NEVER marked available earlier remains muted
                    $cellClass .= ' bg-light-subtle text-muted past-date';
                }
            } elseif ($isAvailable) {
                // Future/Current Available Date (Green) with Slot count
                $cellClass .= ' available-date';
                $statusBadge = '<small class="badge bg-success text-white">' . $slotCount . ' SLOTS</small>';
                // "All Projects" overview: say which projects own them.
                if (!empty($record['projects'])) {
                    $parts = [];
                    foreach ($record['projects'] as $p) {
                        $parts[] = esc($p['name']) . ' (' . (int) $p['count'] . ')';
                    }
                    $statusBadge .= '<small class="d-block text-muted mt-1 lh-sm" style="font-size:.7rem">' . implode(' &middot; ', $parts) . '</small>';
                }
            } else {
                // Future/Current Empty Day (Clickable White)
                $cellClass .= ' bg-white hover-available';
            }

            // Safe JSON attribute assignment so JS can read the slots.
            // Only clickable if it's not a past date
            $escapedSlotsAttr = htmlspecialchars(json_encode($processedSlots), ENT_QUOTES, 'UTF-8');
            $cellDataAttr = $isPast ? '' : 'data-date="' . $currentDateStr . '" data-available="' . ($isAvailable ? '1' : '0') . '" data-slots="' . $escapedSlotsAttr . '"';

            $calendar .= '<td class="' . $cellClass . '" ' . $cellDataAttr . '>';
            $calendar .= '<strong class="d-block text-dark">' . $date . '</strong>';
            $calendar .= $statusBadge;
            $calendar .= '</td>';

            $date++;
        }

        // Fill trailing empty cells (calculated based on remaining days)
        $remainingDays = ($daysInMonth + $firstDayOfMonth - 1) % 7;
        $cellsToFill = $remainingDays === 0 ? 0 : (7 - $remainingDays);

        for ($i = 0; $i < $cellsToFill; $i++) {
            $calendar .= '<td class="bg-light-subtle text-muted"></td>';
        }

        $calendar .= '</tr></tbody></table>';
        return $calendar;
    }

    /**
     * Handles the form submission to Approve a Registry Booking
     */
    public function approveBooking()
    {
        $bookingId = $this->request->getPost('booking_id');

        if (!$bookingId) {
            return redirect()->back()->with('error', 'Invalid Booking ID.');
        }

        $db = \Config\Database::connect();
        $builder = $db->table('registry_bookings');

        $booking = $builder->where('id', $bookingId)->get()->getRow();

        if ($booking) {
            // Update status to Confirmed
            $builder->where('id', $bookingId)->update(['status' => 'Confirmed']);

            // Fetch User Details for the email
            $userModel = new \App\Models\UserModel();
            $user = $userModel->find($booking->user_id);

            if ($user) {
                // Formatting Date & Time for email
                $formattedDate = date('d M Y', strtotime($booking->booking_date));
                $time = $booking->booking_time;

                // Name the project. A member may hold registries on more than
                // one project, and "your registry is approved" is ambiguous
                // without saying which one.
                $projectName = '';
                if (! empty($booking->project_id)) {
                    $projectName = (new \App\Models\ProjectModel())
                        ->find((int) $booking->project_id)['project_name'] ?? '';
                }

                // Send Email to the User
                $email = \Config\Services::email();
                $email->setTo($user['email']);
                $email->setSubject('Registry Slot Booking Approved'
                    . ($projectName !== '' ? ' — ' . $projectName : '') . ' - Nivara Grand');

                $message = "Hello " . esc($user['first_name']) . ",<br><br>";
                $message .= "Your registry slot booking"
                          . ($projectName !== '' ? " for <b>" . esc($projectName) . "</b>" : '')
                          . " on <b>{$formattedDate}</b> at <b>{$time}</b> has been successfully approved.<br><br>";
                $message .= "Thank you for choosing Nivara Grand.";

                $email->setMessage($message);
                $email->send();
            }

            return redirect()->back()->with('success', 'Booking approved and email sent successfully.');
        }

        return redirect()->back()->with('error', 'Booking not found.');
    }

    /**
     * Handles the form submission to Reschedule a Missed Registry Booking
     */
    public function rescheduleBooking()
    {
        $bookingId = $this->request->getPost('booking_id');
        $newDate = $this->request->getPost('new_booking_date');
        $newTime = $this->request->getPost('new_booking_time');

        if (!$bookingId || !$newDate || !$newTime) {
            return redirect()->back()->with('error', 'Invalid input data for rescheduling.');
        }

        $db = \Config\Database::connect();
        $builder = $db->table('registry_bookings');

        $booking = $builder->where('id', $bookingId)->get()->getRow();

        if (! $booking) {
            return redirect()->back()->with('error', 'Booking not found.');
        }

        // A booking is rescheduled within ITS OWN project's calendar. Registry
        // calendars are per project, so a date offered by one project is not
        // automatically valid for another.
        $bookingProjectId = (int) ($booking->project_id ?? 0);
        if ($bookingProjectId <= 0) {
            return redirect()->back()->with('error',
                'This booking is not linked to a project, so it cannot be rescheduled. Please recreate it.');
        }

        // The booking's project must itself have the date open.
        $slotDate = $this->registryDateModel->openDateFor($bookingProjectId, $newDate);

        if (! $slotDate) {
            return redirect()->back()->with('error',
                'That date is not open for this booking\'s project.');
        }

        $slots = json_decode($slotDate['time_slots'] ?? '[]', true);
        if (! is_array($slots) || ! in_array($newTime, $slots, true)) {
            return redirect()->back()->with('error', 'That time slot is not offered on the selected date.');
        }

        // Clash check — this was missing entirely, so two bookings could be
        // rescheduled onto the same slot. Scoped to the project, since the same
        // slot is legitimately available in every project's calendar.
        $clash = $this->db->table('registry_bookings')
            ->where('project_id', $bookingProjectId)
            ->where('booking_date', $newDate)
            ->where('booking_time', $newTime)
            ->where('id !=', (int) $bookingId)
            ->whereIn('status', ['Pending', 'Confirmed', 'Processed'])
            ->countAllResults();

        if ($clash > 0) {
            return redirect()->back()->with('error', 'That slot is already taken for this project.');
        }

        // Update status back to Pending and set the new date and time
        $builder->where('id', $bookingId)->update([
            'booking_date' => $newDate,
            'booking_time' => $newTime,
            'status' => 'Pending',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success', 'Booking successfully rescheduled to ' . date('d M Y', strtotime($newDate)) . ' at ' . $newTime);
    }

    /**
     * API Endpoint / Cron Script to mark past pending bookings as Missed
     */
    public function markMissedBookings()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('registry_bookings');
        $today = Time::now('Asia/Kolkata')->toDateString();

        // Mark Pending bookings as Missed if their booking_date is strictly before today
        $builder->where('status', 'Pending')
                ->where('booking_date <', $today)
                ->update([
                    'status' => 'Missed',
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

        $affectedRows = $db->affectedRows();

        return $this->response->setJSON([
            'success' => true,
            'message' => "Successfully marked {$affectedRows} past pending bookings as Missed."
        ]);
    }

    /**
     * View to display the Data Table of Approved Bookings
     */
    public function approvedBookings()
    {
        $db = \Config\Database::connect();

        // Project scope, shared with the dashboard and the payment queues.
        $scope     = new \App\Services\ProjectScopeService();
        $projectId = $scope->resolve();

        // Fetch only Approved/Confirmed bookings, join with Users table
        $approvedBookings = $db->table('registry_bookings')
            ->select('registry_bookings.*, users.first_name, users.last_name, users.email, users.mobile, users.ref_code, projects.project_name')
            ->join('users', 'users.id = registry_bookings.user_id', 'left')
            ->join('projects', 'projects.id = registry_bookings.project_id', 'left')
            ->where($projectId !== null ? ['registry_bookings.project_id' => $projectId] : [])
            ->where('registry_bookings.status', 'Confirmed') // 'Confirmed' indicates Approved
            ->orderBy('registry_bookings.booking_date', 'DESC')
            ->orderBy('registry_bookings.booking_time', 'ASC')
            ->get()->getResultArray();

        $data = array_merge($scope->viewData(), [
            'title' => 'Approved Registry Bookings',
            'approvedBookings' => $approvedBookings
        ]);

        return view('registry/approvedbookings', $data); // Assuming you saved the view file here
    }

    public function processedBookings()
    {
        $db = \Config\Database::connect();

        // Project scope, shared with the dashboard and the payment queues.
        $scope     = new \App\Services\ProjectScopeService();
        $projectId = $scope->resolve();

        $processedBookings = $db->table('registry_bookings')
            ->select('registry_bookings.*, users.first_name, users.last_name, users.email, users.mobile, users.ref_code, projects.project_name')
            ->join('users', 'users.id = registry_bookings.user_id', 'left')
            ->join('projects', 'projects.id = registry_bookings.project_id', 'left')
            ->where($projectId !== null ? ['registry_bookings.project_id' => $projectId] : [])
            ->where('registry_bookings.status', 'Processed')
            ->orderBy('registry_bookings.booking_date', 'DESC')
            ->get()->getResultArray();

        $data = array_merge($scope->viewData(), [
            'title' => 'Processed Registry Bookings',
            'processedBookings' => $processedBookings
        ]);

        return view('registry/processedbookings', $data);
    }

    public function cancelledBookings()
    {
        $db = \Config\Database::connect();

        // Project scope, shared with the dashboard and the payment queues.
        $scope     = new \App\Services\ProjectScopeService();
        $projectId = $scope->resolve();

        $cancelledBookings = $db->table('registry_bookings')
            ->select('registry_bookings.*, users.first_name, users.last_name, users.email, users.mobile, users.ref_code, projects.project_name')
            ->join('users', 'users.id = registry_bookings.user_id', 'left')
            ->join('projects', 'projects.id = registry_bookings.project_id', 'left')
            ->where($projectId !== null ? ['registry_bookings.project_id' => $projectId] : [])
            ->where('registry_bookings.status', 'Cancelled')
            ->orderBy('registry_bookings.booking_date', 'DESC')
            ->get()->getResultArray();

        $data = array_merge($scope->viewData(), [
            'title' => 'Cancelled Registry Bookings',
            'cancelledBookings' => $cancelledBookings
        ]);

        return view('registry/cancelledbookings', $data);
    }

    /**
     * Grid of MISSED registry bookings (booked date passed without action),
     * each with a "Reschedule / assign new date" action. Landed from the
     * admin dashboard's "Missed / Overdue" indicator.
     */
    public function missedBookings()
    {
        $this->markPastPendingMissed();
        $db = \Config\Database::connect();

        // Project scope, shared with the dashboard and the payment queues.
        $scope     = new \App\Services\ProjectScopeService();
        $projectId = $scope->resolve();

        $missedBookings = $db->table('registry_bookings')
            ->select('registry_bookings.*, users.first_name, users.last_name, users.email, users.mobile, users.ref_code, projects.project_name')
            ->join('users', 'users.id = registry_bookings.user_id', 'left')
            ->join('projects', 'projects.id = registry_bookings.project_id', 'left')
            ->where($projectId !== null ? ['registry_bookings.project_id' => $projectId] : [])
            ->where('registry_bookings.status', 'Missed')
            ->orderBy('registry_bookings.booking_date', 'ASC')
            ->orderBy('registry_bookings.booking_time', 'ASC')
            ->get()->getResultArray();

        // Future available dates (with open time slots) for the reschedule picker.
        $today = Time::now('Asia/Kolkata')->toDateString();
        // Keyed by PROJECT then date — each project's own dates only; see calendar().
        $futureDatesMap = $this->registryDateModel->futureDatesByProject(
            array_map(static fn ($b) => (int) ($b['project_id'] ?? 0), $missedBookings),
            $today
        );

        return view('registry/missedbookings', array_merge($scope->viewData(), [
            'title'                       => 'Missed Registry Bookings',
            'missedBookings'              => $missedBookings,
            'availableDatesForReschedule' => json_encode($futureDatesMap),
        ]));
    }

    // --- ADMINISTRATIVE DATE MANAGEMENT ---

    public function manageDates()
    {
        $dates = $this->registryDateModel->orderBy('booking_date', 'ASC')->findAll();
        return view('registry/manage_dates', ['title' => 'Manage Available Registry Slots', 'dates' => $dates]);
    }

    public function addDate()
    {
        $this->registryDateModel->insert([
            'booking_date'    => $this->request->getPost('date'),
            'total_slots'     => $this->request->getPost('total_slots'),
            'available_slots' => $this->request->getPost('total_slots')
        ]);
        return redirect()->to('/admin/registry/dates')->with('success', 'Date added successfully.');
    }

    public function editDate()
    {
        $id = $this->request->getPost('id');
        $this->registryDateModel->update($id, [
            'total_slots'     => $this->request->getPost('total_slots'),
            'available_slots' => $this->request->getPost('available_slots')
        ]);
        return redirect()->to('/admin/registry/dates')->with('success', 'Date updated.');
    }

    public function deleteDate($id)
    {
        $hasBookings = $this->db->table('registry_bookings')->where('registry_date_id', $id)->countAllResults();
        if ($hasBookings > 0) return redirect()->back()->with('error', 'Cannot delete date: Existing appointments detected.');

        $this->registryDateModel->delete($id);
        return redirect()->to('/admin/registry/dates')->with('success', 'Date removed.');
    }

    // --- STATUS UPDATES & HELPERS ---

    /**
     * The registry fulfilment pipeline, in order. Each post-Confirmed stage has
     * a matching timestamp column on registry_bookings (stamped when reached),
     * which powers the admin dashboard "Registry Overview — Distribution".
     */
    private const STAGE_STAMP = [
        'Processed' => 'processed_at',
        'Received'  => 'received_at',
        'Scanned'   => 'scanned_at',
        'Uploaded'  => 'uploaded_at',
        'Delivered' => 'delivered_at',
    ];

    /**
     * Advance (or set) a booking's fulfilment stage. Admin-only.
     * POST /registry/updatestatus  { id, status }
     */
    public function updateStatus()
    {
        // The permission filter is disabled app-wide, so gate explicitly here.
        $isAdmin = session()->get('isAdmin')
            || strtolower((string) session()->get('role_name')) === 'admin'
            || (int) session()->get('verified') === 4;
        if (!$isAdmin) {
            return redirect()->to('/dashboard')->with('error', 'You are not authorised to perform this action.');
        }

        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        $allowed = array_merge(['Pending', 'Confirmed', 'Cancelled', 'Missed'], array_keys(self::STAGE_STAMP));
        if (!in_array($status, $allowed, true)) {
            return redirect()->back()->with('error', 'Invalid registry status.');
        }

        $booking = $this->db->table('registry_bookings')->where('id', $id)->get()->getRow();
        if (!$booking) return redirect()->back()->with('error', 'Booking record not found.');

        $update = ['status' => $status, 'updated_at' => date('Y-m-d H:i:s')];

        // Stamp the timestamp for this stage (and any earlier pipeline stage that
        // was skipped) so funnel counts and the throughput chart stay consistent.
        if (isset(self::STAGE_STAMP[$status])) {
            $now = date('Y-m-d H:i:s');
            foreach (self::STAGE_STAMP as $stage => $col) {
                // Backfill any prior stage that has no timestamp yet, up to and
                // including the selected stage.
                if (empty($booking->$col)) {
                    $update[$col] = $now;
                }
                if ($stage === $status) { break; }
            }
        }

        $this->db->transStart();
        if ($status == 'Cancelled' && $booking->status != 'Cancelled' && $booking->registry_date_id) {
            $dateRecord = $this->registryDateModel->find($booking->registry_date_id);
            if ($dateRecord) {
                $this->registryDateModel->update($booking->registry_date_id, ['available_slots' => $dateRecord['available_slots'] + 1]);
            }
        }
        $this->db->table('registry_bookings')->where('id', $id)->update($update);
        $this->db->transComplete();

        return redirect()->back()->with('success', "Booking status updated to $status.");
    }

    public function checkSlots($dateId)
    {
        $date = $this->registryDateModel->find($dateId);
        return $this->response->setJSON($date ? [
            'status'    => 'success',
            'available' => $date['available_slots'],
            'total'     => $date['total_slots']
        ] : ['status' => 'error', 'message' => 'Date record missing.']);
    }

    // Registry Document Preperation
    public function registryDoc()
    {
        // Admin-only, URL-access only (hidden from the sidebar for everyone).
        // The permission filter is disabled app-wide, so gate explicitly here.
        $isAdmin = session()->get('isAdmin')
            || strtolower((string) session()->get('role_name')) === 'admin'
            || (int) session()->get('verified') === 4;
        if (!$isAdmin) {
            return redirect()->to('/dashboard')->with('error', 'You are not authorised to access this page.');
        }

        $data = [
            'title' => 'Registry Document',
        ];

        return view('registry/registrydoc', $data);
    }

    /**
     * Generates and streams the Sale Deed PDF.
     * GET /registry/download-pdf
     *
     * Uses fpdf2 with HarfBuzz shaping for correct Devanagari rendering.
     * One-time server setup: pip install fpdf2
     * The Python script is embedded directly — no stale file issues.
     */
    public function downloadPdf()
    {
        $pyScript = <<<'PYTHON'
# -*- coding: utf-8 -*-
"""
generate_registry.py
Sale Deed PDF using fpdf2 with HarfBuzz Devanagari shaping.
Usage: python3 generate_registry.py /path/to/output.pdf
Requirements: pip install fpdf2
"""
import sys, os
from fpdf import FPDF

def find_font(candidates):
    for p in candidates:
        if os.path.exists(p): return p
    return None

REG_PATH = find_font([
    os.path.join(os.path.dirname(os.path.abspath(__file__)), 'NotoSansDevanagari-Regular.ttf'),
    'C:/fonts/NotoSansDevanagari-Regular.ttf',
    'C:/Windows/Fonts/NotoSansDevanagari-Regular.ttf',
    '/usr/share/fonts/truetype/noto/NotoSansDevanagari-Regular.ttf',
    '/usr/share/fonts/noto/NotoSansDevanagari-Regular.ttf',
])
BOLD_PATH = find_font([
    os.path.join(os.path.dirname(os.path.abspath(__file__)), 'NotoSansDevanagari-Bold.ttf'),
    'C:/fonts/NotoSansDevanagari-Bold.ttf',
    'C:/Windows/Fonts/NotoSansDevanagari-Bold.ttf',
    '/usr/share/fonts/truetype/noto/NotoSansDevanagari-Bold.ttf',
    '/usr/share/fonts/noto/NotoSansDevanagari-Bold.ttf',
])
if not REG_PATH:
    sys.exit("ERROR: NotoSansDevanagari-Regular.ttf not found.\n"
             "Place it next to this script.\n"
             "Download: https://fonts.google.com/noto/specimen/Noto+Sans+Devanagari")

# ── Page geometry (all in mm) ──────────────────────────────────────────────
LM   = 22    # left margin
RM   = 22    # right margin
TM   = 18    # top margin
BM   = 32    # bottom margin (footer area)
PW   = 210   # A4 width
PH   = 297   # A4 height
UW   = PW - LM - RM
FS   = 11    # base font size
LH   = 5.5  # base line height mm

class SaleDeedPDF(FPDF):

    def setup(self):
        self.set_margins(LM, TM, RM)
        self.set_auto_page_break(True, margin=BM)
        self.add_font('ND',  '', REG_PATH)
        self.add_font('NDB', '', BOLD_PATH or REG_PATH)
        # Enable HarfBuzz shaping for Devanagari throughout the document
        self.set_text_shaping(True, script='Deva', language='HIN')

    def footer(self):
        self.set_y(-(BM - 4))
        self.set_draw_color(0, 0, 0)
        self.set_line_width(0.3)
        self.line(LM, self.get_y(), PW - RM, self.get_y())
        self.ln(2)
        self.set_font('ND', size=8)
        col = UW / 3
        y = self.get_y()
        self.set_xy(LM, y)
        self.cell(col, 5, 'हस्ताक्षर विक्रेता', align='L')
        self.set_xy(LM + col, y)
        self.cell(col, 5, 'उप पंजायक बहरोड़  |  जिला-कोटपूतली-बहरोड़', align='C')
        self.set_xy(LM + col*2, y)
        self.cell(col, 5, f'हस्ताक्षर क्रेता    Page {self.page_no()}', align='R')

    # ── Helpers ───────────────────────────────────────────────────────────

    def N(self, size=FS):
        self.set_font('ND', size=size)

    def B(self, size=FS):
        self.set_font('NDB', size=size)

    def para(self, text, bold=False, align='J', after=2.5, size=FS):
        self.set_font('NDB' if bold else 'ND', size=size)
        self.multi_cell(UW, LH, text, align=align)
        self.ln(after)

    def section(self, text, size=FS+1):
        self.ln(3)
        self.B(size)
        y0 = self.get_y()
        self.multi_cell(UW, LH, text, align='L')
        y1 = self.get_y()
        # underline
        self.set_line_width(0.3)
        self.set_draw_color(0, 0, 0)
        tw = self.get_string_width(text)
        self.line(LM, y1, LM + min(tw, UW), y1)
        self.ln(2)

    def kv(self, left, right):
        self.B(FS)
        y = self.get_y()
        self.set_xy(LM, y)
        self.cell(UW * 0.42, LH, left,  align='L')
        self.set_xy(LM + UW * 0.42, y)
        self.cell(UW * 0.58, LH, right, align='R', new_x='LMARGIN', new_y='NEXT')
        self.ln(1)

    def photo_header(self):
        bw, bh = 28, 35
        y = self.get_y()

        # Left box — विक्रेता
        self.set_draw_color(100, 100, 100)
        self.set_line_width(0.5)
        self.rect(LM, y, bw, bh)
        self.set_font('ND', size=7)
        self.set_text_color(150, 150, 150)
        self.set_xy(LM, y + bh/2 - 3)
        self.cell(bw, 5, 'विक्रेता फ़ोटो', align='C')

        # Right box — क्रेता
        self.rect(PW - RM - bw, y, bw, bh)
        self.set_xy(PW - RM - bw, y + bh/2 - 3)
        self.cell(bw, 5, 'क्रेता फ़ोटो', align='C')

        # Title centred between boxes
        self.set_text_color(0, 0, 0)
        self.set_draw_color(0, 0, 0)
        self.set_font('NDB', size=20)
        cx = LM + bw + 2
        cw = UW - bw*2 - 4
        self.set_xy(cx, y + bh/2 - 8)
        self.cell(cw, 12, 'विक्रय पत्र', align='C')
        tw = self.get_string_width('विक्रय पत्र')
        ux = cx + (cw - tw) / 2
        self.set_line_width(0.5)
        self.line(ux, y + bh/2 + 5, ux + tw, y + bh/2 + 5)

        self.set_xy(LM, y + bh + 3)

    def payment_table(self):
        self.ln(2)
        col_w = [UW*0.10, UW*0.22, UW*0.28, UW*0.20, UW*0.20]
        headers = ['क्र०सं०', 'चैक न०', 'बैंक नाम', 'दिनांक', 'प्राप्त राशि']
        rows = [
            ['1.', '', '', '', ''],
            ['2.', 'By T.D.S.', '', '', '810-00'],
            ['3.', '', '', '', ''],
        ]
        rh = 5.5
        # Header row
        self.B(FS-1)
        self.set_fill_color(52, 58, 64)
        self.set_text_color(255, 255, 255)
        for i, (h, w) in enumerate(zip(headers, col_w)):
            nx = 'RIGHT' if i < len(headers)-1 else 'LMARGIN'
            ny = 'LAST'  if i < len(headers)-1 else 'NEXT'
            self.cell(w, rh, h, border=1, align='C', fill=True, new_x=nx, new_y=ny)
        # Data rows
        self.set_text_color(0, 0, 0)
        self.N(FS-1)
        for ri, row in enumerate(rows):
            self.set_fill_color(242, 242, 242) if ri % 2 else self.set_fill_color(255, 255, 255)
            for i, (cell, w) in enumerate(zip(row, col_w)):
                nx = 'RIGHT' if i < len(row)-1 else 'LMARGIN'
                ny = 'LAST'  if i < len(row)-1 else 'NEXT'
                self.cell(w, rh, cell, border=1, align='C', fill=True, new_x=nx, new_y=ny)
        self.set_fill_color(255, 255, 255)
        self.ln(3)

    def numbered_list(self, items):
        nw = 7
        for i, item in enumerate(items, 1):
            y = self.get_y()
            self.set_xy(LM, y)
            self.B(FS)
            self.cell(nw, LH, f'{i}.', align='L')
            self.N(FS)
            self.set_xy(LM + nw, y)
            self.multi_cell(UW - nw, LH, item, align='J')
            self.ln(1)

    def witness_section(self):
        self.ln(6)
        hw = UW / 2
        y  = self.get_y()
        # Headings
        self.B(FS)
        self.set_xy(LM, y)
        self.cell(hw, LH, 'गवाह 1', align='L')
        self.cell(hw, LH, 'गवाह 2', align='L', new_x='LMARGIN', new_y='NEXT')
        # Underlines
        self.set_line_width(0.3)
        gw = self.get_string_width('गवाह 1')
        self.line(LM,      y+LH, LM+gw,      y+LH)
        self.line(LM+hw,   y+LH, LM+hw+gw,   y+LH)
        self.ln(1)
        self.N(9)
        lines = [
            ('---------------------- पुत्र श्री ----------------------',
             '---------------------- पुत्र श्री ----------------------'),
            ('----------------------', '----------------------'),
            ('आधार: ----------------------', 'आधार: ----------------------'),
            ('मोबाईल: ----------------------', 'मोबाईल: ----------------------'),
        ]
        for l, r in lines:
            self.cell(hw, 5, l, align='L')
            self.cell(hw, 5, r, align='L', new_x='LMARGIN', new_y='NEXT')


def generate(out_path):
    pdf = SaleDeedPDF()
    pdf.setup()
    pdf.add_page()

    # Page 1: photo header + title
    pdf.photo_header()
    pdf.ln(2)

    # Key-value rows
    pdf.kv('दिनांक:    ........2026',          'वार:    ......वार')
    pdf.kv('विक्रय मूल्य:',                     'रू0 81,000.00')
    pdf.kv('विक्रय भूमि रकबा:',                 '1.0000 वर्ग मीटर')
    pdf.kv('विक्रेता:',                         'ए.के.एस. डवलपर्स एण्ड बिल्डर्स प्रा० लि०')
    pdf.kv('क्रेता:',                           'श्री दिनेश कुमार पुत्र श्री मामचंद')
    pdf.ln(3)

    pdf.para('ग्राम जैनपुरबास तहसील बहरोड़ जिला कोटपूतली-बहरोड़ राज०', bold=True, align='C', after=3)

    pdf.para('यह विलेख ए-के-एस- डवलपर्स एण्ड बिल्डर्स प्रा० लि० (पैन न० AAFCA4789G) एक पंजीकृत कम्पनी जिसका रजि० ऑफ़िस 306 रूट्स टावर, लक्ष्मी नगर, दिल्ली 110092 है जरिये मुख्त्यारआम मैसर्स ग्राण्ड सफायर इन्फ्राटेक प्रा० लि० (पैन न० AADCG5133A) एक पंजीकृत कम्पनी जिसका ऑफ़िस प्रथम तल, प्लाट न० 70, उद्योग विहार फेस 6, सेक्टर 37, गुरुग्राम 122001, हरियाणा है जरिये अधिकृत हस्ताक्षरकर्ता श्री दिलीप सिंह पुत्र श्री तेजसिंह उम्र 41 साल जाति राजपूत निवासी दिंघी, तह० राजाखेड़ा, जिला धौलपुर राजस्थान (आधार न० 3770 1651 9788) जिसे आगे विक्रेता कहा गया है तथा जो इस विक्रय पत्र के प्रथम पक्षकार है।')
    pdf.para('एवं', bold=True, align='C', after=2)
    pdf.para('श्री दिनेश कुमार पुत्र श्री मामचंद उम्र 42 साल जाति छीपी निवासी 102, नजदीक हनुमान बगीची, कायस्थ वाड़ा, वार्ड न० 6, सोहना, गुरुग्राम 122103 हरियाणा (आधार न० 8008 7075 9919 एवं पैन न० APKPK6674H) जिसे आगे क्रेता कहा गया है एवं जो इस विक्रय पत्र का द्वितीय पक्षकार है, के मध्य निष्पादित किया गया हैं।')

    pdf.section('विक्रय की जा रही भूमि का विवरण')
    pdf.para('चूँकि ग्राम जैनपुरबास तहसील बहरोड़ जिला कोटपूतली-बहरोड़ राज० में आराजी खाता सं० 22 खसरा न० 748 रकबा 0.2593 है० कुल किता 1 रकबा 0.2593 हैक्टेयर में से 1/2593 हिस्सा जोकि 1.0000 वर्ग मीटर भूमि जमाबन्दी अंतिम चौसला आधार संवत 2073-2076 में पंजीकरण के आधार पर प्रथम पक्षकार की हिस्सानुसार खातेदारी की भूमि है। जिस पर प्रथम पक्षकार खातेदार व काबिज है। इस प्रकार प्रथम पक्षकार उक्त भूमि के हिस्सानुसार मालिक व स्वामी है। प्रथम पक्ष को उक्त भूमि को बेचने का सम्पूर्ण अधिकार प्राप्त है। उक्त भूमि सड़क व आबादी से दूर हैं।')
    pdf.para('यह है कि उक्त भूमि का स्वामित्व प्रथम पक्षकार का है। प्रथम पक्षकार का इस पर कब्जा हैं तथा प्रथम पक्षकार को उक्त भूमि को रहन बय करने का अधिकार प्राप्त हैं तथा यह भूमि कहीं दीगर जगह रहन बय नहीं हैं एवं हर भार से मुक्त है।')
    pdf.para('यह है कि प्रथम पक्षकार को अपने दीगर कार्यो हेतु रुपयो की जरुरत है।')

    pdf.section('विक्रय मुल्य एवं अदायगी')
    pdf.para('यह है कि प्रथम पक्षकार ने अपनी उक्त वर्णित भूमि ख०न० 748 रकबा 0.2593 है० कुल किता 1 रकबा 0.2593 हैक्टेयर मे से 1/2593 हिस्सा जोकि 1.0000 वर्ग मीटर (10.761 वर्ग फूट) भूमि प्रथम पक्षकार ने द्वितीय पक्षकार क्रेता को कुल मुब- 81,000/- रु० अक्षरेन इक्यासी हजार रुपये में बेच दी है एवें विक्रय मुल्य की समस्त राशि प्रथम पक्षकार ने कुल मुब- 81,000/- रु० निम्न सारणी अनुसार प्राप्त कर लिये है।')
    pdf.payment_table()
    pdf.para('अब कुछ भी लेना देना शेष नहीं हैं। यह हैं कि उक्त बेचान की गई भूमि पर द्वितीय पक्षकार क्रेता का कब्जा करा दिया गया है।')

    pdf.section('अन्य विवरण')
    pdf.numbered_list([
        'यह है कि उपरोक्त वर्णित विक्रय पत्र मुख्त्यारनामा आम के आधार पर किया जा रहा है जो कि दिनांक 16-04-2019 को उप पंजीयक अधिकारी बहरोड़ के समक्ष निष्पादित किया गया था। एवं उपरोक्त मुख्त्यारनामा आम दिनांक 16-04-2019 उप पंजीयक अधिकारी बहरोड़ के पुस्तक संख्या 6 जिल्द संख्या 1 के पृष्ठ संख्या 4 क्रम संख्या 201903357600002 पर पंजीबद्ध किया गया है तथा अतिरिक्त पुस्तक संख्या 6 जिल्द संख्या 1 के पृष्ठ संख्या 16 से 22 पर चस्पा किया गया है।',
        'यह है कि उपरोक्त मुख्त्यारनामा आम आज दिनांक -----------2026 को पूर्ण रुप से मान्य है। एवं मुख्त्यारकर्ता आज दिनांक ---------------2026 को जीवित है तथा मुख्त्यारआम यथाप्रभावी हैं।',
        'यह है कि इस विक्रय पत्र को पंजीकृत (Registration fees) करवाने का खर्चा विक्रेता की जिम्मेदारी हैं।',
        'यह है कि उपरोक्त वर्णित विक्रय की जा रही भूमि प्रथम पक्ष के स्वत्व स्वामित्व एवं आधिपत्य की भूमि हैं। उक्त विक्रय की गई भूमि पर प्रथम पक्ष को समस्त वैधानिक अधिकार प्राप्त हैं।',
        'यह कि उक्त भूमि क्रेता को केवल High-Tech Farming (आधुनिक खेती) के लिए बेचान करी गई हैं। एवं क्रेता ने विक्रेता को आश्वासन दिलाया हैं कि वह उक्त भूमि में स्वयं या किसी और से High-Tech Farming (आधुनिक खेती) करवाएगा।',
        'विक्रय की गयी भूमि को विक्रेता ने कही भी किसी भी व्यक्ति को विक्रय, दान, हस्तांतरण, बंधक, गिरवी वसीयत इत्यादी नही किया हैं और ना ही किसी व्यक्ति की जमानत इत्यादी दी गई हैं।',
        'विक्रय की जा रही भूमि पर मुझ विक्रेता ने किसी भी शासकीय अर्ध, शासकीय संस्था, बैंक, सोसायटी आदि से कोई कर्ज या भार इत्यादी नही लिया हैं और ना ही किसी भी प्रकार का प्रकरण या कार्यवाही लंबित हैं।',
        'विक्रय की जा रही भूमि के सम्बंध मे किसी भी कार्यालय, बैंक, सोसायटी, पंचायत, न्यायालय इत्यादी मे कोई प्रकरण या कानूनी कार्यवाही विचाराधिन नही हैं व इसकी समस्त जिम्मेवारी हम विक्रेता लेते है। एवं इसके लिये प्रथम पक्षकार हमेशा जिम्मेवार रहेगा।',
        'उक्त भूमि पर विरासत बाबत किसी भी प्रकार का कोई विवाद या प्रकरण या कानूनी कार्यवाही लंबित व विचाराधीन नहीं है। अर्थात उपरोक्त वर्णित विक्रय की जा रही भूमि पूर्णतः साफ व पाक हैं एवं पूर्णतः भार रहित हैं।',
        'यह है कि उपरोक्त वर्णित विक्रय भूमि पर उपरोक्त क्रेता का कब्ज़ा दखल मालिकाना हक दे दिया गया हैं। और आज तारीख से उपरोक्त क्रेता उक्त वर्णित भूमि के हिस्सानुसार मालिक व भूमि स्वामी हो चुके है। और अब विक्रेता व उसके उतराधिकारी इत्यादी का उपरोक्त वर्णित विक्रय भूमि intersecting पर कोई स्वत्व, स्वामित्व एवम आधिपत्य शेष नही रहा हैं।',
        'यदि कोई भी व्यक्ति उक्त वर्णित भूमि के सम्बंध मे कोई दावा या झगड़ा या अन्य कोई न्यायालयी या किसी भी प्रकार की कानूनी कार्यवाही करता हैं तो वह असत्य व अवैधानीक समझी जावेगी और उसकी समस्त जिम्मेवारी विक्रेता की होगी।',
        'यह कि क्रेता आज दिनांक -------------2026 के बाद कभी भी उक्त भूमि में High-Tech Farming (आधुनिक खेती) स्वयं कर सकता हैं एवं किसी और से करवा सकता हैं।',
        'यह कि उक्त भूमि पर होने वाली High-Tech Farming (आधुनिक खेती) के लिए विक्रेता अपने खर्चे पर प्रीफैब स्ट्रक्चर (Pre-fabricated Structure) बनवाएगा जिसपर क्रेता का मालिकाना होंगे। एवं उक्त प्रीफैब स्ट्रक्चर (Pre-fabricated structure) पर सम्पुर्ण रूप से मालिकाना हक क्रेता का होगा।',
    ])

    pdf.ln(3)
    pdf.para('अतः यह बयनामा हमने हमारी राजीखुशी बदुरुस्ती होश हवास में पांच सादा पेपर पर लिख दिया कि सनद रहे समय पर काम आवे।', bold=True, align='C', after=3)

    pdf.B(FS)
    pdf.write(LH, 'नोट :- ')
    pdf.N(FS)
    pdf.multi_cell(UW, LH, 'वसीका नवीस के रजिस्टर न० -------------- पर दर्ज है, प्रारूप द्वारा, --------------------------------- वसीका नवीस, उप पंजीयक परिसर भिवाड़ी कहे पक्षकार न० 1 व पक्षकार न० 2 के यह बयनामा लिखा गया। जिसे पढ़कर, पढ़वाकर, सुनकर, समझकर, सही होना मानकर स्वयं निष्पादक ने दस्तखत/ अंगूठा निशानी किये।', align='J')
    pdf.ln(2)
    pdf.para('आज दिनांक ----/----/2026 वार -------वार ।', after=6)

    # Signature row
    pdf.B(FS)
    pdf.cell(UW/2, LH, 'हस्ताक्षर विक्रेता', align='C')
    pdf.cell(UW/2, LH, 'हस्ताक्षर क्रेता',  align='C', new_x='LMARGIN', new_y='NEXT')

    pdf.witness_section()

    pdf.output(out_path)


if __name__ == '__main__':
    out = sys.argv[1] if len(sys.argv) > 1 else '/tmp/sale_deed.pdf'
    generate(out)
    print(f"OK:{out}")

PYTHON;

        // Inject ROOTPATH so Python finds the .ttf font files
        // Convert Windows backslashes to forward slashes and escape for Python string
        $rootForPython = rtrim(str_replace('\\', '/', ROOTPATH), '/');
        $pyScript = str_replace(
            "os.path.dirname(os.path.abspath(__file__))",
            "r'" . $rootForPython . "'",
            $pyScript
        );

        // Write script to a unique temp file
        $scriptFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'reg_' . uniqid() . '.py';
        $outFile    = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'reg_' . uniqid() . '.pdf';
        file_put_contents($scriptFile, $pyScript);

        $pythonCmd = (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? 'python' : 'python3';
        $cmd       = $pythonCmd . ' -B -u ' . escapeshellarg($scriptFile) . ' ' . escapeshellarg($outFile);
        $result    = shell_exec($cmd . ' 2>&1');

        @unlink($scriptFile);

        if (!file_exists($outFile)) {
            log_message('error', 'PDF generation failed: ' . $result);
            return $this->response
                ->setStatusCode(500)
                ->setHeader('Content-Type', 'text/plain')
                ->setBody("PDF generation failed:\n" . $result . "\n\nCommand: " . $cmd);
        }

        $pdf = file_get_contents($outFile);
        @unlink($outFile);

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="Sale_Deed_Vikray_Patra.pdf"')
            ->setHeader('Content-Length', strlen($pdf))
            ->setBody($pdf);
    }

}
