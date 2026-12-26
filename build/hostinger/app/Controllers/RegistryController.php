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

}
