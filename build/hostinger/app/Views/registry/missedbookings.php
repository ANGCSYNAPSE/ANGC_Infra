<?= view('layouts/header'); ?>

<!-- DataTables CSS -->
<link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
<script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
</head>

<body>

    <div id="wrapper">

        <?= view('layouts/topbar'); ?>

        <div class="left-side-menu">
            <div class="h-100" data-simplebar>
                <?= view('layouts/sidemenu'); ?>
                <div class="clearfix"></div>
            </div>
        </div>

        <div class="content-page">
            <div class="content">
                <div class="container-fluid">
                    <?php
                        $uv = esc(session()->get('verified'));
                        $uarray = [4, 9];
                        if (in_array($uv, $uarray)) { ?>

                    <!-- page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Missed Registry Bookings</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">ANGC Infra</a></li>
                                        <li class="breadcrumb-item"><a href="<?= site_url('registry/calendar') ?>">Registry</a></li>
                                        <li class="breadcrumb-item active">Missed Bookings</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Flash messages -->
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

                    <div class="row">
                        <div class="col-12">
                            <?= view('partials/_project_scope', [
                                    'projectScope'     => $projectScope     ?? null,
                                    'projectScopeName' => $projectScopeName ?? 'All Projects',
                                    'scopeProjects'    => $scopeProjects    ?? [],
                                    'scopeIsMulti'     => $scopeIsMulti     ?? false,
                            ]) ?>

                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-white border-bottom pt-4 pb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div>
                                        <h4 class="card-title fs-4 text-danger mb-0">
                                            <i class="bi bi-calendar-x-fill me-2"></i> Missed / Overdue Registry Requests
                                        </h4>
                                        <p class="text-muted small mb-0 mt-1">The booked date has passed without action. Assign a new date so the customer can complete the registry.</p>
                                    </div>
                                    <a href="<?= site_url('registry/calendar') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-calendar3 me-1"></i> Open Calendar</a>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="missedBookingsTable" class="table table-bordered table-striped table-hover dt-responsive nowrap w-100">
                                            <thead class="table-dark">
                                                <tr>
                                                    <th>Missed Date &amp; Time</th>
                                                    <th>Customer Name</th>
                                                    <th>Project</th>
                                                    <th>Email ID</th>
                                                    <th>Mobile</th>
                                                    <th>Ref Code</th>
                                                    <th>Status</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (!empty($missedBookings)): foreach ($missedBookings as $booking):
                                                    $fullName      = trim(($booking['first_name'] ?? '') . ' ' . ($booking['last_name'] ?? ''));
                                                    $fullName      = $fullName !== '' ? $fullName : 'N/A';
                                                    $formattedDate = date('d M Y', strtotime($booking['booking_date'])); ?>
                                                    <tr>
                                                        <td class="align-middle">
                                                            <strong class="text-danger"><?= esc($formattedDate) ?></strong><br>
                                                            <span class="badge bg-dark mt-1"><i class="bi bi-clock me-1"></i><?= esc($booking['booking_time']) ?></span>
                                                        </td>
                                                        <td class="align-middle fw-semibold"><?= esc($fullName) ?></td>
                                                        <td class="align-middle"><?= esc($booking['email'] ?? 'N/A') ?></td>
                                                        <td class="align-middle"><?= esc($booking['mobile'] ?? 'N/A') ?></td>
                                                        <td class="align-middle text-primary fw-bold"><?= esc($booking['ref_code'] ?? 'N/A') ?></td>
                                                        <td class="align-middle"><span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i> Missed</span></td>
                                                        <td class="align-middle text-center">
                                                            <button type="button" class="btn btn-sm btn-warning reschedule-btn shadow-sm fw-bold text-dark"
                                                                    data-id="<?= esc($booking['id']) ?>"
                                                                    data-name="<?= esc($fullName) ?>"
                                                                    data-olddate="<?= esc($formattedDate) ?>"
                                                                    data-oldtime="<?= esc($booking['booking_time']) ?>"
                                                                    data-project="<?= (int) ($booking['project_id'] ?? 0) ?>">
                                                                <i class="bi bi-calendar-event me-1"></i> Assign New Date
                                                            </button>
                                                        </td>
                                                        <td class="align-middle"><?= esc($booking['project_name'] ?? '—') ?></td>
                                                    </tr>
                                                <?php endforeach; endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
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
                                        <h5 class="modal-title" id="rescheduleModalLabel"><i class="bi bi-calendar-event me-1"></i> Assign a New Registry Date</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p class="mb-3">Reschedule booking for <strong id="reschedule_user_name" class="text-primary"></strong></p>
                                        <p class="text-muted small border-bottom pb-3">Missed Slot: <span id="reschedule_old_slot" class="fw-bold text-danger"></span></p>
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
                                        <div id="reschedule_no_dates" class="alert alert-warning small mb-0 d-none">
                                            No future available dates are set up yet. Add availability in the <a href="<?= site_url('registry/calendar') ?>">Registry Calendar</a> first.
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-warning fw-bold text-dark">Save New Date</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <?php } else { ?>
                        <div class="alert alert-danger mt-4" role="alert">You do not have permission to view this page.</div>
                    <?php } ?>

                </div> <!-- container -->
            </div> <!-- content -->
            <?= view('layouts/adminfooter.php') ?>
        </div>
    </div>

    <?= view('layouts/offcanvas'); ?>

    <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net/js/jquery.dataTables.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js') ?>"></script>
    <script src="<?= base_url('assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') ?>"></script>
    <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>

    <script>
        const availableRescheduleDates = <?= isset($availableDatesForReschedule) ? $availableDatesForReschedule : '{}' ?>;

        $(document).ready(function () {
            $('#missedBookingsTable').DataTable({
                "order": [[0, "asc"]],
                "language": { "emptyTable": "No missed bookings — everything is on track. 🎉" },
                "pageLength": 25,
                "responsive": true
            });

            const rescheduleModal = new bootstrap.Modal(document.getElementById('rescheduleModal'));

            $('#missedBookingsTable tbody').on('click', '.reschedule-btn', function () {
                const btn = $(this);
                $('#reschedule_booking_id').val(btn.data('id'));
                $('#reschedule_user_name').text(btn.data('name'));
                $('#reschedule_old_slot').text(btn.data('olddate') + ' at ' + btn.data('oldtime'));

                const dateSelect = $('#new_booking_date');
                const timeSelect = $('#new_booking_time');
                dateSelect.empty().append('<option value="">-- Select Available Date --</option>');
                timeSelect.empty().append('<option value="">-- Select Time Slot --</option>').prop('disabled', true);

                // Registry calendars are per project, so offer only the dates
                // belonging to THIS booking's project. Falls back to an empty
                // list rather than another project's dates.
                const projId = String(btn.data('project') || '');
                const projDates = availableRescheduleDates[projId] || {};
                window.__rescheduleProjectDates = projDates;

                const dates = Object.keys(projDates);
                $('#reschedule_no_dates').toggleClass('d-none', dates.length > 0);
                dates.forEach(function (date) {
                    const d = new Date(date);
                    const formatted = d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
                    dateSelect.append('<option value="' + date + '">' + formatted + '</option>');
                });

                rescheduleModal.show();
            });

            $('#new_booking_date').on('change', function () {
                const selectedDate = $(this).val();
                const timeSelect = $('#new_booking_time');
                timeSelect.empty().append('<option value="">-- Select Time Slot --</option>');
                const projDates = window.__rescheduleProjectDates || {};
                if (selectedDate && projDates[selectedDate]) {
                    projDates[selectedDate].forEach(function (slot) {
                        const [hourString, minute] = slot.split(':');
                        const hour = parseInt(hourString);
                        const ampm = hour >= 12 ? 'PM' : 'AM';
                        const hour12 = hour % 12 || 12;
                        timeSelect.append('<option value="' + slot + '">' + hour12 + ':' + minute + ' ' + ampm + '</option>');
                    });
                    timeSelect.prop('disabled', false);
                } else {
                    timeSelect.prop('disabled', true);
                }
            });
        });
    </script>

</body>
</html>
