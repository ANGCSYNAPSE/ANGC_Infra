<?= view('layouts/header'); ?>

    <!-- plugins -->
    <link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- Icons CSS -->
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />

    <!-- App CSS -->
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

    <!-- Config js -->
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 1.5rem;
            border: none;
        }
        
        /* Available Date Card Styling */
        .calendar-cell {
            border-radius: 1rem;
            transition: all 0.2s ease-in-out;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            width: 100px;
            height: 110px;
            background-color: #43a88f; /* Green */
            color: white;
            box-shadow: 0 4px 8px rgba(25, 135, 84, 0.2);
            border: 2px solid transparent;
        }
        
        .calendar-cell:hover {
            background-color: #146c43; /* Darker green on hover */
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(25, 135, 84, 0.3);
        }

        .calendar-cell.selected {
            background-color: #f45d3d !important; /* Blue for selected */
            color: white !important;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.3);
            transform: scale(1.05);
            border-color: #0a58ca;
        }

        /* Custom styles for time slots */
        .slot-btn {
            border: 2px solid #f45d3d;
            color: #f45d3d;
            background-color: transparent;
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
        }
        .slot-btn:hover {
            background-color: #eaf1fa;
        }
        .slot-btn.selected {
            background-color: #f45d3d;
            color: white;
            box-shadow: 0 4px 6px rgba(13, 110, 253, 0.2);
        }
        
        /* Styles for already booked slots */
        .slot-btn.booked {
            border-color: #dd5c7a;
            color: #dd5c7a;
            background-color: #f8d7da;
            cursor: not-allowed;
            opacity: 0.8;
        }
        .slot-btn.booked:hover {
            background-color: #f8d7da;
        }

        html body.registry-process-page .registry-month-nav a.btn { display:inline-flex; align-items:center; justify-content:center; gap:6px; min-width:100px; min-height:42px; padding:9px 12px !important; border:1px solid #bfdbfe !important; border-radius:10px !important; background:#eff6ff !important; color:#1d4ed8 !important; font-size:13px !important; font-weight:600; line-height:1.2; white-space:nowrap; text-decoration:none; box-shadow:none !important; }
        html body.registry-process-page .registry-month-nav a.btn:hover { background:#dbeafe !important; border-color:#93c5fd !important; }
        html body.registry-process-page .registry-month-nav a.btn:focus-visible { outline:2px solid #2563eb; outline-offset:3px; }
        html body.registry-process-page .registry-month-nav a.btn.disabled { background:#f8fafc !important; border-color:#e2e8f0 !important; color:#94a3b8 !important; opacity:1 !important; pointer-events:none; }
        html body.registry-process-page .registry-month-nav a.btn i { font-size:12px; line-height:1; flex-shrink:0; }
        @media (max-width:767.98px) {
            html body.registry-process-page .page-title-box { padding:16px 0 !important; }
            html body.registry-process-page .page-title { font-size:24px !important; line-height:1.25; }
            html body.registry-process-page #registryBookingCard { border-radius:16px; }
            html body.registry-process-page #registryBookingCard > .card-header { padding:14px 14px 0 !important; }
            html body.registry-process-page #registryBookingCard .card-title { font-size:18px !important; margin-bottom:0; }
            html body.registry-process-page #registryBookingCard > .card-body { padding:16px 14px !important; }
            html body.registry-process-page .registry-month-nav { display:grid !important; grid-template-columns:80px minmax(0,1fr) 80px; gap:8px; padding-bottom:14px !important; margin-bottom:16px !important; }
            html body.registry-process-page .registry-month-nav a.btn { width:80px; min-width:0; min-height:42px; gap:5px; padding:8px 5px !important; font-size:12px !important; }
            html body.registry-process-page .registry-month-nav h2 { text-align:center; font-size:16px !important; line-height:1.3; }
            html body.registry-process-page .registry-date-grid { min-height:0; gap:10px !important; margin:16px 0 !important; }
            html body.registry-process-page .registry-empty { padding:24px 6px !important; }
            html body.registry-process-page .registry-empty > i { font-size:26px !important; margin-bottom:12px !important; }
            html body.registry-process-page .registry-empty h5 { font-size:14px; line-height:1.5; margin-bottom:6px; }
            html body.registry-process-page .registry-empty p { font-size:12px; line-height:1.5; margin-bottom:0; }
            html body.registry-process-page #bookingForm { margin-top:16px !important; }
            html body.registry-process-page .registry-confirm { margin-top:20px !important; }
            html body.registry-process-page #submitBtn { padding:10px 12px !important; min-height:44px; font-size:14px !important; line-height:1.4; border-radius:10px !important; }
            html body.registry-process-page .calendar-cell { width:76px; height:84px; border-radius:12px; }
            html body.registry-process-page .calendar-cell .fs-2 { font-size:24px !important; }
            html body.registry-process-page .calendar-cell .fs-6 { font-size:12px !important; }
            html body.registry-process-page #slotsSelectionContainer { padding:14px !important; margin-top:16px !important; }
            html body.registry-process-page #slotsSelectionContainer h5 { font-size:15px; line-height:1.5; }
            html body.registry-process-page #slotsSelectionContainer .gap-4 { flex-wrap:wrap; gap:10px !important; }
            html body.registry-process-page .slot-btn { padding:8px 10px; font-size:13px; }
        }
    </style>
</head>

<body class="registry-process-page">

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

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Registry Process</h4>
                                <div class="page-title-right">
                                    <ol class="breadcrumb m-0">
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                        <li class="breadcrumb-item active">Registry Process</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    
                    <?php 
                        $uv = esc(session()->get('verified'));
                        $uarray = [3,6,7,8,9];
                    if (in_array($uv, $uarray)) { ?>

                        <div class="row">
                            <div class="col-lg-12">
                                
                                <!-- Flash Messages -->
                                <?php if (session()->getFlashdata('success')) : ?>
                                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                                        <i class="bi bi-check-circle-fill me-2"></i><strong>Success!</strong> <?= esc(session()->getFlashdata('success')) ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php endif; ?>

                                <?php if (session()->getFlashdata('error')) : ?>
                                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                                        <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Oops!</strong> <?= esc(session()->getFlashdata('error')) ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="card shadow-sm" id="registryBookingCard">
                                    <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                                        <h4 class="card-title fs-4 text-primary">Book Registry Slot</h4>
                                    </div>
                                    <div class="card-body">
                                        <?php
                                            $date = new DateTime($displayYear . '-' . $displayMonth . '-01');
                                            $year = $date->format('Y');
                                            $month = $date->format('m');
                                            $monthName = $date->format('F');

                                            // Check if the displayed month is the current month or in the past
                                            $isCurrentOrPastMonth = ($displayYear <= $currentMonthTime->getYear() && $displayMonth <= $currentMonthTime->getMonth());

                                            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);

                                            // Calculate next and previous month/year
                                            $prevMonth = date('m', strtotime('-1 month', strtotime($year . '-' . $month . '-01')));
                                            $prevYear = date('Y', strtotime('-1 month', strtotime($year . '-' . $month . '-01')));
                                            $nextMonth = date('m', strtotime('+1 month', strtotime($year . '-' . $month . '-01')));
                                            $nextYear = date('Y', strtotime('+1 month', strtotime($year . '-' . $month . '-01')));
                                        ?>
                                        
                                        <div class="registry-month-nav d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                                            <a href="/properties/registryprocess/<?= $prevYear ?>/<?= $prevMonth ?>" class="btn btn-outline-secondary<?= $isCurrentOrPastMonth ? ' disabled' : '' ?>" <?= $isCurrentOrPastMonth ? 'aria-disabled="true" tabindex="-1"' : '' ?>>
                                                <i class="bi bi-chevron-left"></i> Previous
                                            </a>
                                            <h2 class="h4 fw-bold text-dark mb-0"><?= $monthName ?> <?= $year ?></h2>
                                            <a href="/properties/registryprocess/<?= $nextYear ?>/<?= $nextMonth ?>" class="btn btn-outline-secondary">
                                                Next <i class="bi bi-chevron-right"></i>
                                            </a>
                                        </div>

                                        <!-- Render ONLY available dates -->
                                        <div class="registry-date-grid d-flex flex-wrap gap-3 justify-content-center my-4">
                                            <?php
                                            $hasAvailableDates = false;
                                            
                                            for ($day = 1; $day <= $daysInMonth; $day++) {
                                                $dateFormatted = sprintf('%04d-%02d-%02d', $year, $month, $day);
                                                $isAvailable = isset($availableDates[$dateFormatted]);
                                                
                                                $currentDateYMD = date('Y-m-d');
                                                $isPast = (strtotime($dateFormatted) < strtotime($currentDateYMD)); 
                                                $isTooSoon = (strtotime($dateFormatted) < strtotime($minSelectableDate)); 

                                                // Only show the box if it is available, not past, and not too soon
                                                if ($isAvailable && !$isPast && !$isTooSoon) {
                                                    $hasAvailableDates = true;
                                                    
                                                    // Get short day name (Mon, Tue) and short month (Jan, Feb)
                                                    $dayName = date('D', strtotime($dateFormatted));
                                                    $monthShort = date('M', strtotime($dateFormatted));
                                                    
                                                    $slotsJson = htmlspecialchars(json_encode($availableDates[$dateFormatted]), ENT_QUOTES, 'UTF-8');
                                                    
                                                    echo '<div class="calendar-cell" data-date="' . $dateFormatted . '" data-slots="' . $slotsJson . '">';
                                                    echo '<span class="fs-6 fw-normal mb-1 opacity-75">' . $dayName . '</span>';
                                                    echo '<span class="fs-2 fw-bold lh-1">' . $day . '</span>';
                                                    echo '<span class="fs-6 fw-normal mt-1 opacity-75">' . $monthShort . '</span>';
                                                    echo '</div>';
                                                }
                                            }

                                            // Fallback if there are absolutely no slots available to click in this month
                                            if (!$hasAvailableDates) {
                                                echo '<div class="registry-empty w-100 text-center text-muted py-5">';
                                                echo '<i class="bi bi-calendar-x fs-1 d-block mb-3 text-secondary"></i>';
                                                echo '<h5 class="fw-normal">No available registry slots for ' . $monthName . ' ' . $year . '.</h5>';
                                                echo '<p class="small">Please check the next month for availability.</p>';
                                                echo '</div>';
                                            }
                                            ?>
                                        </div>

                                        <form id="bookingForm" action="/properties/registryprocess" method="POST" class="mt-4">
                                            <!-- Hidden input field to hold the CSRF token -->
                                            <?= csrf_field() ?>
                                            
                                            <!-- Hidden inputs to capture selections. Populated with old() to retain state if redirected back -->
                                            <input type="hidden" name="selected_date" id="selectedDateInput" value="<?= esc(old('selected_date')) ?>">
                                            <input type="hidden" name="selected_slot" id="selectedSlotInput" value="<?= esc(old('selected_slot')) ?>">
                                            <!-- Hidden flag for SweetAlert re-confirmation -->
                                            <input type="hidden" name="cancel_previous" id="cancelPreviousInput" value="0">
                                            
                                            <!-- Time Slots Display Container -->
                                            <div id="slotsSelectionContainer" class="mt-4 bg-light rounded-3 p-4" style="display: none; border: 1px dashed #dee2e6;">
                                                <h5 class="fw-bold text-dark mb-3">Select a Time Slot <span class="text-primary fw-normal ms-1" id="displaySelectedDateText"></span></h5>
                                                
                                                <div id="slotsWrapper" class="d-flex flex-wrap gap-2 mb-3">
                                                    <!-- Slots injected here via JS -->
                                                </div>

                                                <!-- Color Legend -->
                                                <div class="mt-3 text-muted small border-top pt-3 d-flex align-items-center gap-4">
                                                    <span><span class="d-inline-block rounded-circle me-2" style="width:12px;height:12px;background-color:#fff;border:2px solid #f45d3d;"></span> Available Slot</span>
                                                    <span><span class="d-inline-block rounded-circle me-2" style="width:12px;height:12px;background-color:#f8d7da;border:2px solid #dd5c7a;"></span> Booked Slot</span>
                                                </div>
                                            </div>

                                            <div class="registry-confirm text-center mt-5">
                                                <p id="message" class="text-danger small mb-3" style="display:none;">Please select both an available date and a time slot.</p>
                                                <button 
                                                    type="submit" 
                                                    id="submitBtn" 
                                                    disabled
                                                    class="btn btn-primary btn-lg w-100 fw-bold py-3 rounded-3 shadow-sm">
                                                    Confirm Registry Booking
                                                </button>
                                            </div>
                                        </form>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    <?php }?> 

                </div> <!-- container -->

            </div> <!-- content -->

            <!-- Footer -->
            <?= view('layouts/footer.php') ?>

        </div>

    </div>
    <!-- END wrapper -->

    <!-- Theme Settings -->
    <?= view('layouts/offcanvas'); ?>

    <!-- Vendor js -->
    <script src="<?=site_url("assets/js/vendor.min.js")?>"></script>

    <!-- App js -->
    <script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
    
    <!-- SweetAlert2 js -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        "use strict";
        const dateCells = document.querySelectorAll('.calendar-cell');
        const selectedDateInput = document.getElementById('selectedDateInput');
        const selectedSlotInput = document.getElementById('selectedSlotInput');
        const submitBtn = document.getElementById('submitBtn');
        const message = document.getElementById('message');
        
        const slotsContainer = document.getElementById('slotsSelectionContainer');
        const slotsWrapper = document.getElementById('slotsWrapper');
        const displaySelectedDateText = document.getElementById('displaySelectedDateText');

        // Function to format 24h time to 12h AM/PM
        function formatTime12h(timeStr) {
            const [hourStr, minute] = timeStr.split(':');
            let hour = parseInt(hourStr);
            const ampm = hour >= 12 ? 'PM' : 'AM';
            hour = hour % 12 || 12;
            return `${hour}:${minute} ${ampm}`;
        }
        
        // Formats date like "Mon, Jan 15" for display
        function formatDateForDisplay(dateStr) {
            const dateObj = new Date(dateStr);
            return dateObj.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
        }

        // Handle Date Click
        dateCells.forEach(cell => {
            cell.addEventListener('click', () => {
                if (cell.dataset.date) {
                    
                    // Reset previous selections
                    dateCells.forEach(c => c.classList.remove('selected'));
                    cell.classList.add('selected');
                    
                    const dateStr = cell.dataset.date;
                    selectedDateInput.value = dateStr;
                    displaySelectedDateText.textContent = `on ${formatDateForDisplay(dateStr)}`;
                    
                    // Reset Slot
                    selectedSlotInput.value = '';
                    submitBtn.disabled = true;
                    message.style.display = 'none';

                    // Load slots for the selected date
                    const slotsData = cell.dataset.slots;
                    if (slotsData) {
                        try {
                            const slotsArray = JSON.parse(slotsData);
                            slotsWrapper.innerHTML = ''; // Clear old slots
                            
                            if(slotsArray.length > 0) {
                                slotsArray.forEach(slotData => {
                                    // Handle both old flat strings (e.g. "10:00") and new objects containing status
                                    const isObject = typeof slotData === 'object' && slotData !== null;
                                    const slotTime = isObject ? (slotData.time || slotData.slot) : slotData;
                                    const isBooked = isObject ? (slotData.booked === true || slotData.status === 'Booked') : false;

                                    const btn = document.createElement('button');
                                    btn.type = 'button';
                                    btn.textContent = formatTime12h(slotTime);
                                    btn.dataset.time = slotTime;
                                    
                                    if (isBooked) {
                                        // Disable and style if the slot is already booked
                                        btn.className = 'slot-btn booked';
                                        btn.disabled = true;
                                        btn.title = 'This slot is already booked';
                                    } else {
                                        // Standard available slot
                                        btn.className = 'slot-btn';
                                        btn.addEventListener('click', function() {
                                            // clear other selected slots
                                            document.querySelectorAll('.slot-btn:not(.booked)').forEach(b => b.classList.remove('selected'));
                                            this.classList.add('selected');
                                            
                                            selectedSlotInput.value = this.dataset.time;
                                            submitBtn.disabled = false; // Enable submission
                                            message.style.display = 'none';
                                        });
                                    }
                                    
                                    slotsWrapper.appendChild(btn);
                                });
                                slotsContainer.style.display = 'block';
                            } else {
                                slotsContainer.style.display = 'none';
                            }
                        } catch(e) {
                            console.error("Error parsing slots data:", e);
                            slotsContainer.style.display = 'none';
                        }
                    }
                }
            });
        });

        // Handle Form Submission Validation
        document.getElementById('bookingForm').addEventListener('submit', (e) => {
            if (selectedDateInput.value === "" || selectedSlotInput.value === "") {
                e.preventDefault();
                message.style.display = 'block';
            }
        });

        // =========================================================
        // SweetAlert Handler for Duplicate User Bookings
        // =========================================================
        <?php if (session()->getFlashdata('confirm_rebook')) : ?>
        Swal.fire({
            title: 'Duplicate Booking Found!',
            text: "You already have a booking scheduled for the future. Do you want to cancel your previous booking and secure this new slot instead?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#43a88f',
            cancelButtonColor: '#dd5c7a',
            confirmButtonText: 'Yes, cancel & rebook',
            cancelButtonText: 'No, keep my old booking'
        }).then((result) => {
            if (result.isConfirmed) {
                // User confirmed: flag to overwrite old booking and re-submit the form
                document.getElementById('cancelPreviousInput').value = '1';
                document.getElementById('bookingForm').submit();
            } else {
                // User declined: Reset flag so we don't accidentally wipe it later
                document.getElementById('cancelPreviousInput').value = '0';
            }
        });
        <?php endif; ?>
    </script>

</body>
</html>