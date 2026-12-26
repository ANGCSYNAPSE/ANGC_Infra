<!DOCTYPE html>
<html lang="en">
    
<head>
        <meta charset="utf-8" />
        <title>Users | Nivara Grand</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content=""A fully featured System To Generate Earnings" name="description" />
        <meta content="iMolecule" name="author" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <?= view('layouts/_favicon') ?>

		<!-- Icons CSS -->
        <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />

        <!-- App CSS -->
        <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

        <!-- Config js -->
        <script src="<?= base_url('assets/js/config.js?v=20261026') ?>"></script>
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
            .calendar-cell {
                border-radius: 0.75rem;
                transition: background-color 0.2s, border-color 0.2s;
                cursor: pointer;
            }
            .calendar-cell.selected {
                background-color: #f45d3d !important;
                color: white;
            }
            .calendar-cell:not(.selected):hover {
                background-color: #e9ecef;
            }
            .calendar-cell.disabled {
                cursor: not-allowed;
                background-color: #e9ecef !important;
                color: #adb5bd !important;
                opacity: 0.6;
            }
            .calendar-cell.today {
                background-color: #eaf1fa;
                font-weight: bold;
            }
            .btn-primary.disabled {
                background-color: #6c757d;
                border-color: #6c757d;
                cursor: not-allowed;
            }
        </style>

    </head>

    <body>

        <!-- Begin page -->
        <div id="wrapper">

            <!-- Topbar Start -->
            <?= view('layouts/topbar'); ?> 
            <!-- end Topbar -->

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
                                    <h4 class="page-title">Withdrawals</h4>
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                            <li class="breadcrumb-item active">Completed Withdrawals</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">View My Approved WithDrawals</h4>
                                    </div>
                                    <div class="card-body">
                                        <?php
                                            $date = new DateTime($currentMonth . '-01');
                                            $year = $date->format('Y');
                                            $month = $date->format('m');
                                            $monthName = $date->format('F');

                                            $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                                            $firstDayOfMonth = date('w', strtotime($year . '-' . $month . '-01'));
                                            $firstDayOfMonth = ($firstDayOfMonth == 0) ? 7 : $firstDayOfMonth;
                                            $blankDays = $firstDayOfMonth - 1;
                                        ?>
                                        <!-- Hidden input field to hold the CSRF token -->
                                        <?= csrf_field() ?>
                                        <div class="p-5 shadow-lg max-w-lg mx-auto">
                                        <div class="d-flex justify-content-between align-items-center mb-4">
                                            <h2 class="h4 fw-bold text-dark mb-0"><?= $monthName ?> <?= $year ?></h2>
                                        </div>

                                        <div class="row row-cols-7 g-1 text-center text-secondary fw-semibold mb-2">
                                            <div class="col">Mon</div>
                                            <div class="col">Tue</div>
                                            <div class="col">Wed</div>
                                            <div class="col">Thu</div>
                                            <div class="col">Fri</div>
                                            <div class="col">Sat</div>
                                            <div class="col">Sun</div>
                                        </div>

                                        <div class="row row-cols-7 g-2 text-center">
                                            <?php
                                            // Create blank placeholders
                                            for ($i = 0; $i < $blankDays; $i++) {
                                                echo '<div class="col"></div>';
                                            }

                                            // Loop through each day of the month
                                            for ($day = 1; $day <= $daysInMonth; $day++) {
                                                $dateFormatted = sprintf('%04d-%02d-%02d', $year, $month, $day);
                                                $isAvailable = isset($availableDates[$dateFormatted]);
                                                $isToday = date('Y-m-d') == $dateFormatted;
                                                
                                                $classes = 'col p-2 calendar-cell';
                                                $classes .= $isToday ? ' today' : '';
                                                $classes .= $isAvailable ? '' : ' disabled';

                                                echo '<div ';
                                                if ($isAvailable) {
                                                    echo 'data-date="' . $dateFormatted . '" ';
                                                }
                                                echo 'class="' . $classes . '">';
                                                echo $day;
                                                echo '</div>';
                                            }
                                            ?>
                                        </div>

                                        <form id="bookingForm" action="/booking" method="post" class="mt-4 text-center">
                                            <input type="hidden" name="selected_date" id="selectedDateInput">
                                            <p id="message" class="text-danger small mb-3" style="display:none;">Please select an available date.</p>
                                            <button 
                                                type="submit" 
                                                id="submitBtn" 
                                                disabled
                                                class="btn btn-primary w-100 fw-semibold py-2 rounded-4 shadow">
                                                Book This Date
                                            </button>
                                        </form>
                                    </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title -->  
                        
                    </div> <!-- container -->

                </div> <!-- content -->

                <!-- Footer -->
                <?= view('layouts/footer.php') ?>

            </div>

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->


        </div>
        <!-- END wrapper -->

        <!-- Theme Settings -->
        <?= view('layouts/themesettings'); ?>

        <!-- Vendor js -->
        <script src="<?= base_url('assets/js/vendor.min.js')?>"></script>

        <!-- App js -->
        <script src="<?= base_url('assets/js/app.js?v=20261026')?>"></script>
        <script>
            const dateCells = document.querySelectorAll('.calendar-cell');
            const selectedDateInput = document.getElementById('selectedDateInput');
            const submitBtn = document.getElementById('submitBtn');
            const message = document.getElementById('message');

            dateCells.forEach(cell => {
                cell.addEventListener('click', () => {
                    if (cell.dataset.date) {
                        dateCells.forEach(c => {
                            c.classList.remove('selected');
                        });
                        
                        cell.classList.add('selected');
                        selectedDateInput.value = cell.dataset.date;
                        submitBtn.disabled = false;
                        message.style.display = 'none';
                    }
                });
            });

            document.getElementById('bookingForm').addEventListener('submit', (e) => {
                if (selectedDateInput.value === "") {
                    e.preventDefault();
                    message.style.display = 'block';
                }
            });
        </script>

        
    </body>

</html>