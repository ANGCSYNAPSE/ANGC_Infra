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

        <!-- third party css -->
        <link href="<?= base_url('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
        <link href="<?= base_url('assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
        <link href="<?= base_url('assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />
        <link href="<?= base_url('assets/libs/datatables.net-select-bs4/css/select.bootstrap4.min.css') ?>" rel="stylesheet" type="text/css" />

		<!-- Icons CSS -->
        <link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />

        <!-- App CSS -->
        <link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />

        <!-- Config js -->
        <script src="<?= base_url('assets/js/config.js?v=20261026') ?>"></script>
        <!-- Google Fonts: Noto Sans Devanagari -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;700&display=swap" rel="stylesheet">
        <!-- html2pdf.js for PDF Export -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

        <style>
            body {
                background-color: #f4f6f9;
            }
            
            .hindi-document {
                font-family: 'Noto Sans Devanagari', sans-serif;
                background: #ffffff;
                /* Fixed equal left and right padding using absolute units (rem) instead of percentages */
                padding: 4rem 4.5rem;
                border-radius: 12px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.08);
                margin-top: 1rem;
                margin-bottom: 2rem;
                font-size: 1.1rem; 
                line-height: 1.8;
                color: #333;
                text-align: justify; /* Justify text to ensure clean, equal-looking margins */
                transition: all 0.3s ease;
            }

            /* Class to apply right before generating PDF for a clean print look */
            .pdf-export-mode {
                box-shadow: none !important;
                border-radius: 0 !important;
                margin-top: 0 !important;
            }
            
            .hindi-document h2 {
                text-align: center;
                font-size: 2rem;
                font-weight: 700;
                text-decoration: underline;
                text-underline-offset: 6px;
                margin-bottom: 2rem;
                color: #1a1a1a;
            }

            .hindi-document h4 {
                font-weight: 700;
                margin-top: 2.5rem;
                margin-bottom: 1rem;
                text-decoration: underline;
                color: #2c3e50;
            }
            
            .witness-box p {
                margin-bottom: 0.5rem;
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
                                    <h4 class="page-title">Registry Document</h4>
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">ANGC Infra</a></li>
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                            <li class="breadcrumb-item active">Registry Document</li>
                                        </ol>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title">View Registry Document</h4>
                                    </div>
                                    <div class="card-body">
                                        <!-- Hidden input field to hold the CSRF token -->
                                        <?= csrf_field() ?>
                                        <!-- Action Bar (Hidden when printing/exporting) -->
                                        <div class="row justify-content-center mt-4 d-print-none">
                                            <div class="col-lg-10 text-end">
                                                <button type="button" class="btn btn-primary shadow-sm fw-bold" onclick="window.print()">
                                                    Print / Save as PDF
                                                </button>
                                            </div>
                                        </div>

                                        <div class="row justify-content-center">
                                            <!-- Document Content -->
                                            <div class="col-lg-10 hindi-document" id="document-content">

                                                <!-- 4.2 inches blank space for Stamp Paper (Reduced by 30% from 6in) -->
                                                <!-- <div style="height: 4.2in;"></div> -->

                                                <h2>विक्रय पत्र</h2>

                                                <!-- Header formatted exactly as per screenshot -->
                                                <div class="fw-bold" style="font-size: 1.2rem; color: #000;">
                                                    <div class="row mb-3">
                                                        <div class="col-6 d-flex">
                                                            <span style="width: 120px;">दिनांक:</span>
                                                            <span>........2026</span>
                                                        </div>
                                                        <div class="col-6 d-flex justify-content-end">
                                                            <span style="margin-right: 60px;">वार:</span>
                                                            <span>......वार</span>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-3">
                                                        <div>विक्रय मूल्य:</div>
                                                        <div>रू0 81,000.00</div>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-3">
                                                        <div>विक्रय भूमि रकबा:</div>
                                                        <div>1.0000 वर्ग मीटर</div>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-3">
                                                        <div>विक्रेता:</div>
                                                        <div>ए.के.एस. डवलपर्स एण्ड बिल्डर्स प्रा० लि०</div>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-5">
                                                        <div>क्रेता:</div>
                                                        <div>श्री दिनेश कुमार पुत्र श्री मामचंद</div>
                                                    </div>
                                                </div>

                                                <p class="text-center mb-4 fw-bold text-dark" style="font-size: 1.3rem;">ग्राम जैनपुरबास तहसील बहरोड़ जिला कोटपूतली-बहरोड़ राज०</p>

                                                <p class="mt-4">यह विलेख ए-के-एस- डवलपर्स एण्ड बिल्डर्स प्रा० लि० (पैन न० AAFCA4789G) एक पंजीकृत कम्पनी जिसका रजि० ऑफ़िस 306 रूट्स टावर, लक्ष्मी नगर, दिल्ली 110092 है जरिये मुख्त्यारआम मैसर्स ग्राण्ड सफायर इन्फ्राटेक प्रा० लि० (पैन न० AADCG5133A) एक पंजीकृत कम्पनी जिसका ऑफ़िस प्रथम तल, प्लाट न० 70, उद्योग विहार फेस 6, सेक्टर 37, गुरुग्राम 122001, हरियाणा है जरिये अधिकृत हस्ताक्षरकर्ता श्री दिलीप सिंह पुत्र श्री तेजसिंह उम्र 41 साल जाति राजपूत निवासी दिंघी, तह० राजाखेड़ा, जिला धौलपुर राजस्थान (आधार न० 3770 1651 9788) जिसे आगे विक्रेता कहा गया है तथा जो इस विक्रय पत्र के प्रथम पक्षकार है।</p>
                                                
                                                <p class="text-center fw-bold fs-5 my-3">एवं</p>

                                                <p>श्री दिनेश कुमार पुत्र श्री मामचंद उम्र 42 साल जाति छीपी निवासी 102, नजदीक हनुमान बगीची, कायस्थ वाड़ा, वार्ड न० 6, सोहना, गुरुग्राम 122103 हरियाणा (आधार न० 8008 7075 9919 एवं पैन न० APKPK6674H) जिसे आगे क्रेता कहा गया है एवं जो इस विक्रय पत्र का द्वितीय पक्षकार है, के मध्य निष्पादित किया गया हैं।</p>
                                                
                                                <h4>विक्रय की जा रही भूमि का विवरण</h4>
                                                <p>चूँकि ग्राम जैनपुरबास तहसील बहरोड़ जिला कोटपूतली-बहरोड़ राज० में आराजी खाता सं० 22 खसरा न० 748 रकबा 0.2593 है० कुल किता 1 रकबा 0.2593 हैक्टेयर में से 1/2593 हिस्सा जोकि 1.0000 वर्ग मीटर भूमि जमाबन्दी अंतिम चौसला आधार संवत 2073-2076 में पंजीकरण के आधार पर प्रथम पक्षकार की हिस्सानुसार खातेदारी की भूमि है। जिस पर प्रथम पक्षकार खातेदार व काबिज है। इस प्रकार प्रथम पक्षकार उक्त भूमि के हिस्सानुसार मालिक व स्वामी है। प्रथम पक्ष को उक्त भूमि को बेचने का सम्पूर्ण अधिकार प्राप्त है। उक्त भूमि सड़क व आबादी से दूर हैं।</p>
                                                <p>यह है कि उक्त भूमि का स्वामित्व प्रथम पक्षकार का है। प्रथम पक्षकार का इस पर कब्जा हैं तथा प्रथम पक्षकार को उक्त भूमि को रहन बय करने का अधिकार प्राप्त हैं तथा यह भूमि कहीं दीगर जगह रहन बय नहीं हैं एवं हर भार से मुक्त है।</p>
                                                <p>यह है कि प्रथम पक्षकार को अपने दीगर कार्यो हेतु रुपयो की जरुरत है।</p>
                                                
                                                <h4>विक्रय मुल्य एवं अदायगी</h4>
                                                <p>यह है कि प्रथम पक्षकार ने अपनी उक्त वर्णित भूमि ख०न० 748 रकबा 0.2593 है० कुल किता 1 रकबा 0.2593 हैक्टेयर मे से 1/2593 हिस्सा जोकि 1.0000 वर्ग मीटर (10.761 वर्ग फूट) भूमि प्रथम पक्षकार ने द्वितीय पक्षकार क्रेता को कुल मुब- 81,000/- रु० अक्षरेन इक्यासी हजार रुपये में बेच दी है एवें विक्रय मुल्य की समस्त राशि प्रथम पक्षकार ने कुल मुब- 81,000/- रु० निम्न सारणी अनुसार प्राप्त कर लिये है।</p>

                                                <table class="table table-bordered table-striped mt-4">
                                                    <thead class="table-dark">
                                                        <tr>
                                                            <th>क्र०सं०</th>
                                                            <th>चैक न०</th>
                                                            <th>बैंक नाम</th>
                                                            <th>दिनांक</th>
                                                            <th>प्राप्त राशि</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>1.</td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                        <tr>
                                                            <td>2.</td>
                                                            <td>By T.D.S.</td>
                                                            <td></td>
                                                            <td></td>
                                                            <td>810-00</td>
                                                        </tr>
                                                        <tr>
                                                            <td>3.</td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <p>अब कुछ भी लेना देना शेष नहीं हैं। यह हैं कि उक्त बेचान की गई भूमि पर द्वितीय पक्षकार क्रेता का कब्जा करा दिया गया है।</p>
                                                
                                                <h4>अन्य विवरण</h4>
                                                
                                                <ol class="ps-4 mb-4">
                                                    <li>यह है कि उपरोक्त वर्णित विक्रय पत्र मुख्त्यारनामा आम के आधार पर किया जा रहा है जो कि दिनांक 16-04-2019 को उप पंजीयक अधिकारी बहरोड़ के समक्ष निष्पादित किया गया था। एवं उपरोक्त मुख्त्यारनामा आम दिनांक 16-04-2019 उप पंजीयक अधिकारी बहरोड़ के पुस्तक संख्या 6 जिल्द संख्या 1 के पृष्ठ संख्या 4 क्रम संख्या 201903357600002 पर पंजीबद्ध किया गया है तथा अतिरिक्त पुस्तक संख्या 6 जिल्द संख्या 1 के पृष्ठ संख्या 16 से 22 पर चस्पा किया गया है।</li>
                                                    <li>यह है कि उपरोक्त मुख्त्यारनामा आम आज दिनांक -----------2026 को पूर्ण रुप से मान्य है। एवं मुख्त्यारकर्ता आज दिनांक ---------------2026 को जीवित है तथा मुख्त्यारआम यथाप्रभावी हैं।</li>
                                                    <li>यह है कि इस विक्रय पत्र को पंजीकृत (Registration fees) करवाने का खर्चा विक्रेता की जिम्मेदारी हैं।</li>
                                                    <li>यह है कि उपरोक्त वर्णित विक्रय की जा रही भूमि प्रथम पक्ष के स्वत्व स्वामित्व एवं आधिपत्य की भूमि हैं। उक्त विक्रय की गई भूमि पर प्रथम पक्ष को समस्त वैधानिक अधिकार प्राप्त हैं।</li>
                                                    <li>विक्रय की गयी भूमि को विक्रेता ने कही भी किसी भी व्यक्ति को विक्रय, दान, हस्तांतरण, बंधक, गिरवी वसीयत इत्यादी नही किया हैं और ना ही किसी व्यक्ति की जमानत इत्यादी दी गई हैं।</li>
                                                    <li>विक्रय की जा रही भूमि पर मुझ विक्रेता ने किसी भी शासकीय अर्ध, शासकीय संस्था, बैंक, सोसायटी आदि से कोई कर्ज या भार इत्यादी नही लिया हैं और ना ही किसी भी प्रकार का प्रकरण या कार्यवाही लंबित हैं।</li>
                                                    <li>विक्रय की जा रही भूमि के सम्बंध मे किसी भी कार्यालय, बैंक, सोसायटी, पंचायत, न्यायालय इत्यादी मे कोई प्रकरण या कानूनी कार्यवाही विचाराधिन नही हैं व इसकी समस्त जिम्मेवारी हम विक्रेता लेते है। एवं इसके लिये प्रथम पक्षकार हमेशा जिम्मेवार रहेगा।</li>
                                                    <li>उक्त भूमि पर विरासत बाबत किसी भी प्रकार का कोई विवाद या प्रकरण या कानूनी कार्यवाही लंबित व विचाराधीन नहीं है। अर्थात उपरोक्त वर्णित विक्रय की जा रही भूमि पूर्णतः साफ व पाक हैं एवं पूर्णतः भार रहित हैं।</li>
                                                    <li>यह है कि उपरोक्त वर्णित विक्रय भूमि पर उपरोक्त क्रेता का कब्ज़ा दखल मालिकाना हक दे दिया गया हैं। और आज तारीख से उपरोक्त क्रेता उक्त वर्णित भूमि के हिस्सानुसार मालिक व भूमि स्वामी हो चुके है। और अब विक्रेता व उसके उतराधिकारी इत्यादी का उपरोक्त वर्णित विक्रय भूमि पर कोई स्वत्व, स्वामित्व एवम आधिपत्य शेष नही रहा हैं।</li>
                                                    <li>यदि कोई भी व्यक्ति उक्त वर्णित भूमि के सम्बंध मे कोई दावा या झगड़ा या अन्य कोई न्यायालयी या किसी भी प्रकार की कानूनी कार्यवाही करता हैं तो वह असत्य व अवैधानीक समझी जावेगी और उसकी समस्त जिम्मेवारी विक्रेता की होगी।</li>
                                                </ol>
                                                
                                                <p class="mt-4 fw-bold text-center">अतः यह बयनामा हमने हमारी राजीखुशी बदुरुस्ती होश हवास में पांच सादा पेपर पर लिख दिया कि सनद रहे समय पर काम आवे।</p>
                                                
                                                <p><strong>नोट :-</strong> वसीका नवीस के रजिस्टर न० -------------- पर दर्ज है, प्रारूप द्वारा, --------------------------------- वसीका नवीस, उप पंजीयक परिसर भिवाड़ी कहे पक्षकार न० 1 व पक्षकार न० 2 के यह बयनामा लिखा गया। जिसे पढ़कर, पढ़वाकर, सुनकर, समझकर, सही होना मानकर स्वयं निष्पादक ने दस्तखत/ अंगूठा निशानी किये।</p>
                                                <p>आज दिनांक ----/----/2026 वार -------वार ।</p>

                                                <div class="row mt-5 text-center fw-bold fs-5">
                                                    <div class="col-6">
                                                        <p>हस्ताक्षर विक्रेता</p>
                                                    </div>
                                                    <div class="col-6">
                                                        <p>हस्ताक्षर क्रेता</p>
                                                    </div>
                                                </div>

                                                <div class="row mt-5 witness-box">
                                                    <div class="col-6">
                                                        <h5 class="fw-bold mb-3 text-decoration-underline">गवाह 1</h5>
                                                        <p>---------------------- <strong>पुत्र श्री</strong> ----------------------</p>
                                                        <p><strong>आधार:</strong> ----------------------</p>
                                                        <p><strong>मोबाईल:</strong> ----------------------</p>
                                                    </div>
                                                    <div class="col-6">
                                                        <h5 class="fw-bold mb-3 text-decoration-underline">गवाह 2</h5>
                                                        <p>---------------------- <strong>पुत्र श्री</strong> ----------------------</p>
                                                        <p><strong>आधार:</strong> ----------------------</p>
                                                        <p><strong>मोबाईल:</strong> ----------------------</p>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title -->  
                        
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
        <?= view('layouts/themesettings'); ?>

        <!-- Vendor js -->
        <script src="<?= base_url('assets/js/vendor.min.js')?>"></script>

        <!-- App js -->
        <script src="<?= base_url('assets/js/app.js?v=20261026')?>"></script>

        <!-- PDF Export Script -->

        
        
    </body>

</html>