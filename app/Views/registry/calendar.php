<?= view('layouts/header'); ?>

<!-- plugins -->
<link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />
<!-- Plugins css -->

<!-- Icons CSS -->
<link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />

<!-- App CSS -->
<link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

<!-- Config js -->
<script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
</head>

<body>

    <!-- Begin page -->
    <div id="wrapper">

        <?= view('layouts/topbar'); ?>

        <!-- ========== Left Sidebar Start ========== -->
        <div class="left-side-menu">

            <div class="h-100" data-simplebar>


                <!--- Sidemenu -->
                <?= view('layouts/sidemenu'); ?>

                <div class="clearfix"></div>

            </div>
            <!-- Sidebar -left -->

        </div>
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">

                <!-- Start Content-->
                <div class="container-fluid">
                    <?php 
                        $uv = esc(session()->get('verified'));
                        $uarray = [4,9];
                    if (in_array($uv, $uarray)) { ?>
                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Registry Management</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item active">Set Slots For Registry</li>
                                    </ol>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="container py-4">
                                <div class="card shadow-lg border-0">
                                    <div class="card-header text-white d-flex justify-content-between align-items-center">
                                        
                                        <a href="<?= site_url("registry/calendar/prev/{$prevYear}/{$prevMonth}") ?>" class="btn btn-light btn-sm text-primary">
                                            <i class="bi bi-chevron-left"></i> Previous
                                        </a>
                                                
                                        <h3 class="card-title text-primary mb-0 fs-5"><?= esc($currentMonthName) ?></h3>
                                                
                                        <a href="<?= site_url("registry/calendar/next/{$nextYear}/{$nextMonth}") ?>" class="btn btn-light btn-sm text-primary">
                                            Next <i class="bi bi-chevron-right"></i>
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <?= view('partials/_project_scope', [
                                            'projectScope'     => $projectScope ?? $calendarProjectId ?? null,
                                            'projectScopeName' => $projectScopeName ?? $calendarProjectName ?? 'Project',
                                            'scopeProjects'    => $scopeProjects ?? [],
                                            'scopeIsMulti'     => $scopeIsMulti ?? false,
                                        ]) ?>
                                        <div class="alert alert-light border py-2 small mb-3">
                                            <?php if (empty($calendarProjectId)): ?>
                                                <strong>All Projects</strong> is an overview &mdash; every project's registry slots for the month, with the project named under each date.
                                                Registry slots belong to a project: click a date and choose the project in the dialog, or pick a project tab above to work on its calendar alone.
                                            <?php else: ?>
                                                Showing and editing registry slots for <strong><?= esc($calendarProjectName ?? 'the selected project') ?></strong> only.
                                            <?php endif; ?>
                                        </div>
                                        
                                        <!-- Time Slot Modal -->
                                        <div class="modal fade" id="slotModal" tabindex="-1" aria-labelledby="slotModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="slotModalLabel">Manage Slots for <span id="modal-date-display" class="text-primary"></span></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <!-- Which project these slots belong to. The tabs above set the
                                                             page's VIEW; the slots' project is chosen HERE. A slot cannot
                                                             belong to "All projects" — a project must be picked to save. -->
                                                        <div class="mb-3">
                                                            <label for="slot-project" class="form-label fw-bold">Project <span class="text-danger">*</span></label>
                                                            <select id="slot-project" class="form-select" required>
                                                                <option value="" <?= empty($calendarProjectId) ? 'selected' : '' ?>>Select a project&hellip;</option>
                                                                <?php foreach (($scopeProjects ?? []) as $sp): ?>
                                                                    <option value="<?= (int) $sp['id'] ?>" <?= (int) ($calendarProjectId ?? 0) === (int) $sp['id'] ? 'selected' : '' ?>><?= esc($sp['project_name']) ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            <div class="form-text" id="slot-project-hint"></div>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Current Time Slots</label>
                                                            <div id="slots-container" class="d-flex flex-wrap gap-2 p-2 border rounded bg-light min-vh-25">
                                                                <!-- Slots will be populated here by JS -->
                                                            </div>
                                                        </div>
                                                        <hr>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-bold">Add New Slot</label>
                                                            <div class="row g-2 align-items-center">
                                                                <div class="col-8">
                                                                    <input type="time" class="form-control" id="new-slot-time">
                                                                </div>
                                                                <div class="col-4">
                                                                    <button class="btn btn-primary w-100" id="btn-add-slot">Add</button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="button" class="btn btn-success" id="btn-save-slots">Save All Slots</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Payment Details Modal -->
                                        <div class="modal fade" id="paymentsModal" tabindex="-1" aria-labelledby="paymentsModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-xl">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-light">
                                                        <h5 class="modal-title" id="paymentsModalLabel">Payment Details: <span id="payment-modal-user" class="text-primary fw-bold"></span></h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body p-0">
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered table-striped mb-0 text-center">
                                                                <thead class="table-dark">
                                                                    <tr>
                                                                        <th>Date</th>
                                                                        <th>Type</th>
                                                                        <th>Txn / Sale ID</th>
                                                                        <th>Method</th>
                                                                        <th>Billed</th>
                                                                        <th>Paid</th>
                                                                        <th>Balance</th>
                                                                        <th>Sold Units</th>
                                                                        <th>Status</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody id="payments-modal-tbody">
                                                                    <!-- Populated dynamically by JS -->
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer bg-light">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Approve Booking Modal -->
                                        <div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
                                            <div class="modal-dialog border-0">
                                                <div class="modal-content">
                                                    <form id="approveForm" action="<?= site_url('registry/approveBooking') ?>" method="POST">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="booking_id" id="approve_booking_id">
                                                        
                                                        <div class="modal-header bg-success text-white">
                                                            <h5 class="modal-title" id="approveModalLabel"><i class="bi bi-check-circle me-1"></i> Approve Booking</h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p class="fs-5 mb-1">Confirm approval for <strong id="approve_user_name" class="text-primary"></strong>?</p>
                                                            <p class="text-muted">Slot: <strong id="approve_date_time" class="text-dark"></strong></p>
                                                            
                                                            <div class="alert alert-info mt-3 py-2">
                                                                <i class="bi bi-envelope me-1"></i> An automated email confirmation will be sent to the user.
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer bg-light">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-success fw-bold">Approve & Send Email</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Reschedule Booking Modal -->
                                        <div class="modal fade" id="rescheduleModal" tabindex="-1" aria-labelledby="rescheduleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog border-0">
                                                <div class="modal-content">
                                                    <form id="rescheduleForm" action="<?= site_url('registry/rescheduleBooking') ?>" method="POST">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="booking_id" id="reschedule_booking_id">

                                                        <div class="modal-header bg-warning text-dark">
                                                            <h5 class="modal-title" id="rescheduleModalLabel"><i class="bi bi-calendar-event me-1"></i> Reschedule Missed Booking</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p class="mb-3">Reschedule booking for <strong id="reschedule_user_name" class="text-primary"></strong></p>
                                                            <p class="text-muted small border-bottom pb-3">Previous Slot: <span id="reschedule_old_slot" class="fw-bold text-danger"></span></p>

                                                            <div class="mb-3">
                                                                <label for="new_booking_date" class="form-label fw-bold">Next Available Date</label>
                                                                <select class="form-select" name="new_booking_date" id="new_booking_date" required>
                                                                    <option value="">-- Select Available Date --</option>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="new_booking_time" class="form-label fw-bold">Time Slot</label>
                                                                <select class="form-select" name="new_booking_time" id="new_booking_time" required disabled>
                                                                    <option value="">-- Select Time Slot --</option>
                                                                </select>
                                                            </div>

                                                        </div>
                                                        <div class="modal-footer bg-light">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-warning fw-bold text-dark">Save Changes</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="alert-container">
                                            <!-- Alerts will be inserted here -->
                                            <?php if (session()->getFlashdata('success')) : ?>
                                                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                                                    <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                </div>
                                            <?php endif; ?>
                                            <?php if (session()->getFlashdata('error')) : ?>
                                                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                                                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                                </div>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Hidden Input to store the latest CSRF Token for GET refreshes -->
                                        <input type="hidden" id="latest-csrf-hash" value="<?= csrf_hash() ?>">

                                        <!-- Calendar Display Area -->
                                        <div id="calendar-body">
                                            <?= $calendar ?>
                                        </div>
                                        
                                        <p class="text-muted small mt-4">
                                            Click on any future date to manage specific time slots for the Land Registry Process.
                                        </p>

                                        <!-- ========================================================= -->
                                        <!-- BOOKED SLOTS TABLE SECTION -->
                                        <!-- ========================================================= -->
                                        <hr class="my-5 border-secondary opacity-25">
                                        
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h4 class="text-primary mb-0 fw-bold">
                                                Pending & Missed Registry Details <span id="booking-date-label" class="text-muted fs-5">for <?= esc($currentMonthName) ?></span>
                                            </h4>
                                            <button class="btn btn-sm btn-outline-primary shadow-sm" id="btn-show-all-bookings" style="display:none;">
                                                <i class="bi bi-arrow-counterclockwise"></i> Show All Month
                                            </button>
                                        </div>
                                        
                                        <div class="table-responsive rounded-3 shadow-sm border border-light">
                                            <table class="table table-bordered table-striped table-hover bg-white mb-0" id="bookingsTable">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>Date & Time</th>
                                                        <th>Customer Name</th>
                                                        <th>Email ID</th>
                                                        <th>Mobile</th>
                                                        <th>Ref Code</th>
                                                        <th>Payment Details</th>
                                                        <th class="text-center">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                    // Process and group the multiple payments to avoid duplicated calendar bookings rows
                                                    $groupedBookings = [];
                                                    if (isset($monthBookings) && !empty($monthBookings)) {
                                                        foreach ($monthBookings as $b) {
                                                            // ONLY SHOW PENDING OR MISSED BOOKINGS
                                                            if (isset($b['status']) && !in_array($b['status'], ['Pending', 'Missed'])) {
                                                                continue;
                                                            }

                                                            // CRITICAL FIX: Use composite key of date+time+email to PREVENT duplicate rows 
                                                            // if the SQL JOIN creates multiples and the 'id' column collides.
                                                            $key = $b['booking_date'] . '_' . $b['booking_time'] . '_' . ($b['email'] ?? 'unknown');
                                                            
                                                            if (!isset($groupedBookings[$key])) {
                                                                $groupedBookings[$key] = [
                                                                    'booking_id'   => $b['id'] ?? 0,
                                                                    // Needed by the reschedule picker: a booking is
                                                                    // rescheduled within its OWN project's calendar.
                                                                    'project_id'   => $b['project_id'] ?? 0,
                                                                    'booking_date' => $b['booking_date'],
                                                                    'booking_time' => $b['booking_time'],
                                                                    'status'       => $b['status'] ?? 'Pending',
                                                                    'first_name' => $b['first_name'] ?? '',
                                                                    'last_name' => $b['last_name'] ?? '',
                                                                    'email' => $b['email'] ?? '',
                                                                    'mobile' => $b['mobile'] ?? '',
                                                                    'ref_code' => $b['ref_code'] ?? '',
                                                                    'payments' => []
                                                                ];
                                                            }
                                                            
                                                            // Check if there is payment data attached to this row
                                                            $hasPaymentData = !empty($b['transaction_id']) || !empty($b['sale_id']);
                                                            
                                                            if ($hasPaymentData) {
                                                                // If the query didn't select sold_units, it will be missing. 
                                                                // We use 'N/A' so it doesn't falsely evaluate to 0 and skip valid payments.
                                                                $soldUnits = isset($b['sold_units']) ? (int)$b['sold_units'] : 'N/A';
                                                                
                                                                // Collect payment if sold_units is not exactly 0
                                                                if ($soldUnits !== 0) {
                                                                    $txnId = !empty($b['transaction_id']) ? $b['transaction_id'] : $b['sale_id'];
                                                                    $paymentKey = md5($txnId); 
                                                                    
                                                                    $groupedBookings[$key]['payments'][$paymentKey] = [
                                                                        'status' => $b['payment_status'] ?? 'Completed',
                                                                        'transaction_id' => $txnId,
                                                                        'sold_units' => $soldUnits,
                                                                        'amount_billed' => $b['amount_billed'] ?? '0.00',
                                                                        'amount_paid' => $b['amount_paid'] ?? '0.00',
                                                                        'balance' => $b['balance'] ?? '0.00',
                                                                        'payment_method' => $b['payment_method'] ?? 'N/A',
                                                                        'payment_date' => $b['payment_date'] ?? 'N/A',
                                                                        'broker_investor' => $b['broker_investor'] ?? 'N/A'
                                                                    ];
                                                                }
                                                            }
                                                        }
                                                    }
                                                    ?>

                                                    <?php if (!empty($groupedBookings)): ?>
                                                        <?php foreach ($groupedBookings as $gb): ?>
                                                            <?php 
                                                                $fullName = esc(trim($gb['first_name'] . ' ' . $gb['last_name']));
                                                                $formattedDateTime = date('d M Y', strtotime($gb['booking_date'])) . ' at ' . esc($gb['booking_time']);
                                                            ?>
                                                            <tr class="booking-row" data-date="<?= esc($gb['booking_date']) ?>">
                                                                <td class="align-middle">
                                                                    <strong class="text-dark"><?= date('d M Y', strtotime($gb['booking_date'])) ?></strong><br>
                                                                    <span class="badge bg-primary mt-1 px-2 py-1"><i class="bi bi-clock me-1"></i><?= esc($gb['booking_time']) ?></span>
                                                                    <?php if ($gb['status'] === 'Missed'): ?>
                                                                        <span class="badge bg-danger mt-1 px-2 py-1">Missed</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td class="align-middle fw-semibold"><?= $fullName ?></td>
                                                                <td class="align-middle"><?= esc($gb['email']) ?></td>
                                                                <td class="align-middle"><?= esc($gb['mobile']) ?></td>
                                                                <td class="align-middle"><span class="text-primary fw-bold"><?= esc($gb['ref_code']) ?></span></td>
                                                                <td class="align-middle text-center">
                                                                    <?php if (!empty($gb['payments'])): ?>
                                                                        <button type="button" class="btn btn-sm btn-info text-white view-payments-btn shadow-sm" 
                                                                                data-payments="<?= htmlspecialchars(json_encode(array_values($gb['payments'])), ENT_QUOTES, 'UTF-8') ?>"
                                                                                data-name="<?= $fullName ?>">
                                                                            <i class="bi bi-credit-card me-1"></i> View Payments (<?= count($gb['payments']) ?>)
                                                                        </button>
                                                                    <?php else: ?>
                                                                        <span class="text-muted small fst-italic">No valid payments</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td class="align-middle text-center">
                                                                    <?php if ($gb['status'] === 'Missed'): ?>
                                                                        <button type="button" class="btn btn-sm btn-warning reschedule-btn shadow-sm"
                                                                                data-id="<?= esc($gb['booking_id']) ?>"
                                                                                data-name="<?= $fullName ?>"
                                                                                data-olddate="<?= date('d M Y', strtotime($gb['booking_date'])) ?>"
                                                                                data-oldtime="<?= esc($gb['booking_time']) ?>"
                                                                                data-project="<?= (int) ($gb['project_id'] ?? 0) ?>">
                                                                            <i class="bi bi-calendar-event me-1"></i> Reschedule
                                                                        </button>
                                                                    <?php else: ?>
                                                                        <button type="button" class="btn btn-sm btn-success approve-btn shadow-sm"
                                                                                data-id="<?= esc($gb['booking_id']) ?>"
                                                                                data-name="<?= $fullName ?>"
                                                                                data-datetime="<?= $formattedDateTime ?>">
                                                                            <i class="bi bi-check-circle me-1"></i> Approve
                                                                        </button>
                                                                    <?php endif; ?>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <tr id="no-bookings-row">
                                                            <td colspan="7" class="text-center text-muted py-5">
                                                                <i class="bi bi-calendar-x fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                                                <span class="fs-5">No pending or missed bookings found for this month yet.</span>
                                                            </td>
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- ========================================================= -->

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- end page title -->

                    <!-- <?php 
                    //     $uv = esc(session()->get('verified'));
                    //     $uarray = [4,9];
                    // if (in_array($uv, $uarray)) { ?> -->



                    <?php }?>

                </div> <!-- container -->

            </div> <!-- content -->

            <!-- Footer -->
            <?= view('layouts/adminfooter.php') ?>

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->


    </div>
    <!-- END wrapper -->

    <!-- Theme Settings -->
    <?= view('layouts/offcanvas'); ?>

    <!-- Vendor js -->

    <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
    <!-- <script src="assets/js/vendor.min.js"></script> -->


    <!-- App js -->
    <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    <!-- <script src="assets/js/app.js"></script> -->

    
    <!-- jQuery (Ensure this is loaded before your script) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        // Load available dates data passed from the controller
        const availableRescheduleDates = <?= isset($availableDatesForReschedule) ? $availableDatesForReschedule : '{}' ?>;

        $(document).ready(function() {
            const urlBase = '<?= url_to('RegistryController::toggleAvailability') ?>';
            const csrfName = '<?= csrf_token() ?>';
            let csrfHash = '<?= csrf_hash() ?>'; // changed const to let to update hash
            const calendarBody = $('#calendar-body');
            const alertContainer = $('#alert-container');
            const slotModal = new bootstrap.Modal(document.getElementById('slotModal'));
            const paymentsModal = new bootstrap.Modal(document.getElementById('paymentsModal'));
            const approveModal = new bootstrap.Modal(document.getElementById('approveModal'));
            const rescheduleModal = new bootstrap.Modal(document.getElementById('rescheduleModal'));

            let currentSelectedDate = '';
            let currentSlots = [];

            // Function to display alerts
            function showAlert(message, type = 'success') {
                alertContainer.html(`
                    <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `);
            }

            // Function to refresh the calendar (reloads the current month via JS)
            function refreshCalendar(message, type = 'success') {
                const currentUrl = window.location.href;
                
                $.get(currentUrl, function(data) {
                    const $parsedData = $(data);
                    const newBody = $parsedData.find('#calendar-body').html();
                    calendarBody.html(newBody);
                    
                    const newCsrf = $parsedData.find('#latest-csrf-hash').val();
                    if (newCsrf) {
                        csrfHash = newCsrf;
                        $('#latest-csrf-hash').val(newCsrf); 
                    }
                    
                    showAlert(message, type);
                }).fail(function() {
                    showAlert('Failed to refresh calendar view.', 'danger');
                });
            }

            // Render slots inside the modal
            function renderSlots() {
                const container = $('#slots-container');
                container.empty();
                
                if (currentSlots.length === 0) {
                    container.html('<span class="text-muted small">No slots added yet. Select a time below to add one.</span>');
                } else {
                    currentSlots.forEach((slotData, index) => {
                        const isObject = typeof slotData === 'object' && slotData !== null;
                        const slotTime = isObject ? (slotData.time || slotData.slot) : slotData;
                        const isBooked = isObject ? slotData.booked : false;
                        
                        const [hourString, minute] = slotTime.split(':');
                        const hour = parseInt(hourString);
                        const ampm = hour >= 12 ? 'PM' : 'AM';
                        const hour12 = hour % 12 || 12;
                        const formattedTime = `${hour12}:${minute} ${ampm}`;

                        if (isBooked) {
                            container.append(`
                                <span class="badge bg-danger fs-6 d-flex align-items-center" title="Booked by user">
                                    ${formattedTime} (Booked)
                                </span>
                            `);
                        } else {
                            container.append(`
                                <span class="badge bg-success fs-6 d-flex align-items-center">
                                    ${formattedTime} 
                                    <span class="ms-2 remove-slot text-white" data-index="${index}" style="cursor:pointer; font-size:1.2em;">&times;</span>
                                </span>
                            `);
                        }
                    });
                }
            }
            
            // --- Event Delegation for Date Clicking ---
            calendarBody.on('click', '.day-cell:not(.text-muted)', function() {
                const cell = $(this);
                currentSelectedDate = cell.data('date');
                
                // ===== Filter Bookings Table for the Selected Date =====
                $('#booking-date-label').html(`for <span class="text-primary fw-bold">${currentSelectedDate}</span>`);
                $('#btn-show-all-bookings').fadeIn(200);

                let visibleCount = 0;
                $('.booking-row').each(function() {
                    if ($(this).data('date') == currentSelectedDate) {
                        $(this).show();
                        visibleCount++;
                    } else {
                        $(this).hide();
                    }
                });

                $('#no-bookings-row').remove();
                if (visibleCount === 0) {
                    $('#bookingsTable tbody').append(`
                        <tr id="no-bookings-row">
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-calendar-x fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                <span class="fs-5">No pending or missed bookings found for ${currentSelectedDate}.</span>
                            </td>
                        </tr>
                    `);
                }
                
                $('#modal-date-display').text(currentSelectedDate);
                $('#new-slot-time').val(''); // Reset input

                // Start from the project this page is viewing (none on the
                // All Projects overview), then load that project's slots for
                // the date. Changing the dropdown reloads.
                $('#slot-project').val(PAGE_PROJECT_ID > 0 ? String(PAGE_PROJECT_ID) : '');
                loadSlotsForProject();

                slotModal.show();
            });

            // Handle "Show All Month" Button
            $('#btn-show-all-bookings').click(function() {
                $('.booking-row').show();
                $('#booking-date-label').html('for <?= esc($currentMonthName) ?>');
                $(this).fadeOut(200);
                
                $('#no-bookings-row').remove();
                if ($('.booking-row').length === 0) {
                    $('#bookingsTable tbody').append(`
                        <tr id="no-bookings-row">
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-calendar-x fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                <span class="fs-5">No pending or missed bookings found for this month yet.</span>
                            </td>
                        </tr>
                    `);
                }
            });

            // Add new slot to the list
            $('#btn-add-slot').click(function() {
                const timeVal = $('#new-slot-time').val();
                if (!timeVal) {
                    alert("Please select a valid time.");
                    return;
                }
                
                if (!currentSlots.includes(timeVal)) {
                    currentSlots.push(timeVal);
                    currentSlots.sort(); // Keep slots ordered chronologically
                    renderSlots();
                    $('#new-slot-time').val('');
                } else {
                    alert("This time slot has already been added.");
                }
            });

            // Remove slot from the list
            $('#slots-container').on('click', '.remove-slot', function() {
                const idx = $(this).data('index');
                currentSlots.splice(idx, 1);
                renderSlots();
            });

            // Which project the dialog is editing: the dropdown, not the page tabs.
            const PAGE_PROJECT_ID = <?= (int) ($calendarProjectId ?? 0) ?>;
            const slotsForUrl     = '<?= url_to('RegistryController::slotsFor') ?>';

            function selectedProjectId() { return parseInt($('#slot-project').val(), 10) || 0; }

            function loadSlotsForProject() {
                const pid  = selectedProjectId();
                const hint = $('#slot-project-hint');
                if (pid === 0) {
                    // Nothing to show until the admin says which project.
                    currentSlots = [];
                    renderSlots();
                    hint.text('Choose the project these slots are for. Registry slots belong to a project.');
                    return;
                }
                hint.text('Loading…');
                $.getJSON(slotsForUrl, { date: currentSelectedDate, project_id: pid })
                    .done(function (res) {
                        currentSlots = (res && res.success && Array.isArray(res.slots)) ? res.slots.slice() : [];
                        renderSlots();
                        if (res.source === 'own') {
                            hint.text('This project’s slots for this date.');
                        } else {
                            hint.text('No slots yet for this project on this date.');
                        }
                    })
                    .fail(function () { hint.text('Could not load slots. Please close and try again.'); });
            }
            $('#slot-project').on('change', loadSlotsForProject);

            // Save slots via AJAX
            $('#btn-save-slots').click(function() {
                
                const plainSlotsToSave = currentSlots.map(slot => {
                    return (typeof slot === 'object' && slot !== null) ? slot.time : slot;
                });
                
                const newStatus = plainSlotsToSave.length > 0 ? 1 : 0;

                // A slot must belong to a project — refuse here, before the
                // request, so nothing is ever saved against "All Projects".
                if (selectedProjectId() === 0) {
                    alert('Choose the project these slots are for first.');
                    $('#slot-project').focus();
                    return;
                }

                $.ajax({
                    url: urlBase,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        [csrfName]: csrfHash,
                        date: currentSelectedDate,
                        is_available: newStatus,
                        slots: plainSlotsToSave,
                        // The project chosen IN THE DIALOG — the row lands where the
                        // admin said, whatever view the page is on.
                        project_id: selectedProjectId()
                    },
                    success: function(response) {
                        if (response.csrfHash) {
                            csrfHash = response.csrfHash;
                            $('#latest-csrf-hash').val(csrfHash); 
                        }

                        if (response.success) {
                            slotModal.hide();
                            // Say which calendar it went to — the grid only shows the
                            // page's own view, so a save to another project is not
                            // visible here and must not look like it vanished.
                            const target = $('#slot-project option:selected').text();
                            refreshCalendar(response.message + ' Saved for: ' + target + '.', 'success');
                        } else {
                            alert(response.message);
                        }
                    },
                    error: function(xhr) {
                        alert('Server error during update.');
                    }
                });
            });

            // View Payments Modal Trigger
            $(document).on('click', '.view-payments-btn', function() {
                const paymentsData = $(this).data('payments');
                const userName = $(this).data('name');
                
                $('#payment-modal-user').text(userName);
                
                const tbody = $('#payments-modal-tbody');
                tbody.empty();
                
                if (paymentsData && paymentsData.length > 0) {
                    paymentsData.forEach(payment => {
                        let statusClass = (payment.status === 'Completed' || payment.status === 'Approved' || payment.status === 'Success') ? 'bg-success' : 'bg-warning text-dark';
                        let pDate = payment.payment_date && payment.payment_date !== 'N/A' ? payment.payment_date.split(' ')[0] : 'N/A';
                        
                        tbody.append(`
                            <tr>
                                <td class="align-middle text-nowrap">${pDate}</td>
                                <td class="align-middle">${payment.broker_investor || 'N/A'}</td>
                                <td class="align-middle fw-medium">${payment.transaction_id || 'N/A'}</td>
                                <td class="align-middle">${payment.payment_method || 'N/A'}</td>
                                <td class="align-middle">&#8377;${payment.amount_billed || '0.00'}</td>
                                <td class="align-middle text-success fw-bold">&#8377;${payment.amount_paid || '0.00'}</td>
                                <td class="align-middle text-danger">&#8377;${payment.balance || '0.00'}</td>
                                <td class="align-middle text-center fw-bold">${payment.sold_units}</td>
                                <td class="align-middle"><span class="badge ${statusClass}">${payment.status}</span></td>
                            </tr>
                        `);
                    });
                } else {
                    tbody.append('<tr><td colspan="9" class="text-center text-muted py-4">No payment details matched the criteria.</td></tr>');
                }
                
                paymentsModal.show();
            });
            
            // Approve Booking Modal Trigger
            $(document).on('click', '.approve-btn', function() {
                const id = $(this).data('id');
                const name = $(this).data('name');
                const datetime = $(this).data('datetime');
                
                $('#approve_booking_id').val(id);
                $('#approve_user_name').text(name);
                $('#approve_date_time').text(datetime);
                
                approveModal.show();
            });

            // Reschedule Booking Modal Trigger
            $(document).on('click', '.reschedule-btn', function() {
                const id = $(this).data('id');
                const name = $(this).data('name');
                const oldDate = $(this).data('olddate');
                const oldTime = $(this).data('oldtime');
                
                $('#reschedule_booking_id').val(id);
                $('#reschedule_user_name').text(name);
                $('#reschedule_old_slot').text(oldDate + ' at ' + oldTime);
                
                // Populate the Date dropdown
                const dateSelect = $('#new_booking_date');
                const timeSelect = $('#new_booking_time');
                
                dateSelect.empty().append('<option value="">-- Select Available Date --</option>');
                timeSelect.empty().append('<option value="">-- Select Time Slot --</option>').prop('disabled', true);

                // Registry calendars are per project — offer only the dates
                // belonging to THIS booking's project, never another's.
                const projId    = String($(this).data('project') || '');
                const projDates = availableRescheduleDates[projId] || {};
                window.__rescheduleProjectDates = projDates;

                // Add dates to dropdown
                Object.keys(projDates).forEach(date => {
                    const d = new Date(date);
                    const formattedDate = d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
                    dateSelect.append(`<option value="${date}">${formattedDate} (${date})</option>`);
                });

                rescheduleModal.show();
            });

            // Handle Date dropdown change to populate Time slots
            $('#new_booking_date').on('change', function() {
                const selectedDate = $(this).val();
                const timeSelect = $('#new_booking_time');
                
                timeSelect.empty().append('<option value="">-- Select Time Slot --</option>');
                
                const projDates = window.__rescheduleProjectDates || {};
                if (selectedDate && projDates[selectedDate]) {
                    const slots = projDates[selectedDate];
                    slots.forEach(slot => {
                        const [hourString, minute] = slot.split(':');
                        const hour = parseInt(hourString);
                        const ampm = hour >= 12 ? 'PM' : 'AM';
                        const hour12 = hour % 12 || 12;
                        const formattedTime = `${hour12}:${minute} ${ampm}`;
                        
                        timeSelect.append(`<option value="${slot}">${formattedTime}</option>`);
                    });
                    timeSelect.prop('disabled', false);
                } else {
                    timeSelect.prop('disabled', true);
                }
            });

        });
    </script>

    <style>
    /* Custom styling for clickables */
    .table-calendar {
        width: 100%;
        table-layout: fixed; /* Ensures uniform column widths */
    }
    .table-calendar td {
        padding: 10px 5px;
        cursor: pointer;
        border: 1px solid #dee2e6;
        transition: background-color 0.2s;
    }
    /* Style for default empty future dates */
    .table-calendar td.hover-available:hover {
        background-color: #e9ecef !important;
    }

    /* Style for available dates */
    .table-calendar td.available-date {
        font-weight: bold;
        border: 2px solid #43a88f; /* Green border for available dates */
    }

    /* Style for days that are past or greyed out */
    .table-calendar td.text-muted {
        cursor: default;
        opacity: 0.7;
    }
    .min-vh-25 {
        min-height: 80px;
    }
    </style>

</body>


</html>
