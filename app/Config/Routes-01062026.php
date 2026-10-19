<?php // app/Config/Routes.php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\VerificationController;

/**
 * @var RouteCollection $routes
 */

// Default route (redirect to login)
// $routes->get('/', 'AuthController::login');
$routes->get('/', 'FrontController::index');
$routes->get('/about', 'FrontController::about');
$routes->get('/tnc', 'FrontController::tnc');
$routes->get('/privacy', 'FrontController::privacy');
$routes->get('/projects', 'FrontController::projects');
$routes->get('/contact', 'FrontController::contact');
$routes->get('/faq', 'FrontController::faq');
$routes->get('/test', 'FrontController::test');
$routes->get('/refund', 'FrontController::refund');
$routes->get('/cancellation', 'FrontController::cancellation');

// Authentication Routes
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::authenticate');
$routes->get('/logout', 'AuthController::logout');
$routes->get('/register', 'AuthController::register'); // New registration route (GET for form)
// $routes->get('/register/(:any)', 'AuthController::registerref/$1'); // New registration route (GET for form)
$routes->post('/registerref', 'AuthController::registerref'); // New registration route (POST for form)
$routes->get('/forgot-password', 'AuthController::forgotPassword'); // New registration route (POST for submission)
$routes->post('/process-forgot-password', 'AuthController::processForgotPassword');
$routes->get('/reset-password/(:any)', 'AuthController::resetPassword/$1');
$routes->post('/update-password', 'AuthController::updatePassword');
//Keep Alive the Login and Registration screen 
$routes->get('keep-alive', function() {
    return 'OK'; // Does nothing but keeps session active
});

$routes->post('lock/verify', 'LockScreenController::verify');

$routes->group('', function($routes) {
    // Route for the actual verification link click
    $routes->get('verify/email/(:segment)', 'VerificationController::verifyEmail/$1');
    
    // Route for the page requiring verification
    $routes->get('verification/required', 'VerificationController::verificationRequired', ['as' => 'verification_required']);
    
    // Route to handle resending the email
    $routes->post('verification/resend', 'VerificationController::resendLink', ['as' => 'verification_resend']);
});

//Admin Routs
$routes->group('admin', ['filter' => ['auth', 'permission:admin:view']], function($routes) {
    $routes->get('updateranks', 'AdminController::updateRanksView', ['filter' => 'permission:admin:view']);     //calling the VIEW 
    $routes->get('generateteamtotal', 'AdminController::generateTeamTotal', ['filter' => 'permission:admin:view']);
    $routes->get('generateuserteamtotal/(:segment)', 'NetworkController::generateUserTeamTotal/$1', ['filter' => ['auth', 'permission:[admin:view]']]);
    $routes->get('generatepassup', 'AdminController::generatePassUpBonus', ['filter' => 'permission:admin:view']);
    $routes->get('backup', 'AdminController::backup');
    $routes->get('credit-notes', 'CreditNoteController::index'); // List all notes
    $routes->get('credit-notes/new', 'CreditNoteController::new', ['filter' => 'permission:credit_note:create']);
    $routes->post('credit-notes/create', 'CreditNoteController::create', ['filter' => 'permission:credit_note:create']);
    $routes->post('genlti', 'AdminController::distributeLifetimeIncome', ['filter' => 'permission:admin:view']); // The AJAX target
    // Admin-facing (session-authenticated; controller also verifies role=admin)
    $routes->get( 'notifications',           'NotificationController::adminIndex');
    $routes->post('notifications/send',      'NotificationController::send');
    $routes->get( 'notifications/preview',   'NotificationController::preview');
 
    
});

//Maintenance Mode
$routes->get('maintenance', 'MaintenanceController::index');
$routes->set404Override('App\\Controllers\\ErrorController::show404');

// Route for the Cron Job (Protect this with a secret key or IP whitelist!)
$routes->get('cron/process-expired-notes/(:any)', 'Admin\CreditNoteController::processExpiredNotes/$1');
// The (:any) segment is a security token you should check inside the method 
// to ensure only your cron server can access it.

// Dashboard (requires login and view permission for dashboard module)
// $routes->get('/dashboard', 'DashboardController::index', ['filter' => ['auth', 'permission:[dashboard:view]']]);
$routes->group('dashboard', function($routes) {
    $routes->get('/', 'DashboardController::index', ['filter' => ['auth', 'permission:[dashboard:view]']]);
    $routes->get('getCreditNotes', 'DashboardController::getCreditNotes');
    $routes->get('getUpcomingPayments',  'DashboardController::getUpcomingPayments');
    $routes->post('sendPaymentReminder', 'DashboardController::sendPaymentReminder');
});

// Add this in app/Config/Routes.php
$routes->get('api/network/tree/(:segment)', 'NetworkController::getTree/$1', ['filter' => ['auth', 'permission:[Network:view]']]);
$routes->get('network/view/(:segment)', 'NetworkController::viewTree/$1', ['filter' => ['auth', 'permission:[Netword:view]']]);

// User Management Routes (requires specific permissions for 'users' module)
$routes->group('users', ['filter' => ['auth', 'permission:users:view']], function($routes) {
    $routes->get('/', 'UserController::index'); // Requires users:view
    $routes->get('create', 'UserController::create', ['filter' => 'permission:users:create']); // Requires users:create
    $routes->post('store', 'UserController::store', ['filter' => 'permission:users:create']); // Requires users:create
    $routes->get('edit/(:num)', 'UserController::edit/$1', ['filter' => 'permission:users:edit']); // Requires users:edit
    $routes->put('update/(:num)', 'UserController::update/$1', ['filter' => 'permission:users:edit']); // Requires users:edit
    $routes->delete('delete/(:num)', 'UserController::delete/$1', ['filter' => 'permission:users:delete']); // Requires users:delete
    $routes->get('list', 'UserController::list', ['filter' => 'permission:users:edit']); // Requires users:edit
    $routes->get('vlist', 'UserController::vlist', ['filter' => 'permission:users:edit']); // Requires users:edit
    $routes->get('pplist', 'UserController::pplist', ['filter' => 'permission:users:edit']); // Requires users:edit
    $routes->get('rlist', 'UserController::rlist', ['filter' => 'permission:users:edit']); // Requires users:edit
    $routes->get('plist', 'UserController::plist', ['filter' => 'permission:users:edit']); // Requires users:edit
    $routes->get('clist', 'UserController::clist', ['filter' => 'permission:users:edit']); // Requires users:edit
    $routes->post('records', 'UserController::getRecords', ['filter' => 'permission:users:view']); // Requires users:view
    $routes->post('vrecords', 'UserController::getVRecords', ['filter' => 'permission:users:view']); // Requires users:view
    $routes->post('pendingpay', 'UserController::getPendingPaymentUsers', ['filter' => 'permission:users:view']); // Requires users:view
    $routes->post('rejrecords', 'UserController::getRejRecords', ['filter' => 'permission:users:view']); // Requires users:view
    $routes->post('pendingrecords', 'UserController::getPenRecords', ['filter' => 'permission:users:view']); // Requires users:view
    $routes->post('companyrecords', 'UserController::getCompanyRecords', ['filter' => 'permission:users:view']); // Requires users:view
    $routes->post('rejectuser', 'UserController::rejectUser', ['filter' => 'permission:users:edit']); // Requires users:update
    $routes->post('updusrrank', 'UserController::upgradeUserRank', ['filter' => 'permission:users:edit']); // Requires profile:edit
    $routes->post('sendfpreminder', 'UserController::sendFirstPaymentReminderEmail', ['filter' => 'permission:users:edit']); // Requires profile:edit
    $routes->post('sendprofilereminder', 'UserController::sendProfileReminder', ['filter' => 'permission:users:edit']); // Requires profile:edit
    $routes->get('getUser/(:num)', 'UserController::getUser/$1');
    $routes->post('updateUser', 'UserController::updateUser');
    $routes->post('setPartialPayment', 'UserController::setPartialPayment');
});

// User-search endpoint for the admin Notifications composer's "Single User"
// target picker. Placed OUTSIDE the users group on purpose — that group is
// filtered by 'permission:users:view', which admin users may not have even
// though they need this endpoint. The controller method does its own
// admin-role check, so dropping the framework filter is safe.
$routes->get('users/searchActive', 'UserController::searchActive', ['filter' => 'auth']);

// User Profile Management (requires specific permissions for 'profile' module)
$routes->group('profile', ['filter' => ['auth', 'permission:profile:view']], function($routes) {
    $routes->get('/', 'ProfileController::index'); // Requires profile:view
    $routes->put('update', 'ProfileController::update', ['filter' => 'permission:profile:edit']); // Requires profile:edit
    $routes->post('update', 'ProfileController::update', ['filter' => 'permission:profile:edit']); // Requires profile:edit
    $routes->post('aadharfupload', 'ProfileController::aadharfupload', ['filter' => 'permission:profile:edit']); // Requires profile:edit
    $routes->post('aadharbupload', 'ProfileController::aadharbupload', ['filter' => 'permission:profile:edit']); // Requires profile:edit
    $routes->post('panupload', 'ProfileController::panupload', ['filter' => 'permission:profile:edit']); // Requires profile:edit
    $routes->post('picupload', 'ProfileController::picupload', ['filter' => 'permission:profile:edit']); // Requires profile:edit
    $routes->post('userVerified', 'ProfileController::userVerified', ['filter' => 'permission:profile:edit']); // Requires profile:edit
    $routes->post('userRejected', 'ProfileController::userRejected', ['filter' => 'permission:profile:edit']); // Requires profile:edit
    $routes->post('markcompany', 'ProfileController::markCompanyUser', ['filter' => 'permission:profile:edit']); // Requires profile:edit
    $routes->post('markverifier', 'ProfileController::markVerifier', ['filter' => 'permission:profile:edit']); // Requires profile:edit
    $routes->post('markaccounts', 'ProfileController::markAccountsUser', ['filter' => 'permission:profile:edit']); // Requires profile:edit
    $routes->post('bkluser', 'ProfileController::blackListUser', ['filter' => 'permission:profile:edit']); // Requires profile:edit
    $routes->post('updusrrank', 'ProfileController::upgradeUserRank', ['filter' => 'permission:profile:edit']); // Requires profile:edit
    $routes->post('userSubmitVerify', 'ProfileController::userSubmitVerify', ['filter' => 'permission:profile:edit']); // Requires profile:edit
    $routes->get('verify/(:num)', 'ProfileController::verify/$1'); // Requires profile:view
    $routes->get('viewuser/(:num)', 'ProfileController::viewuser/$1'); // Requires profile:view
    $routes->post('savegst', 'ProfileController::saveGst', ['filter' => 'permission:profile:edit']);
    $routes->post('removegst', 'ProfileController::removeGst', ['filter' => 'permission:profile:edit']);
    $routes->post('shorturl/createCustom', 'ProfileController::createCustomShortUrl');
    $routes->get('shorturl/checkName', 'ProfileController::checkCustomShortUrlName');

    // ── Addon Users ──────────────────────────────────────────────
    $routes->get('addon/list',              'AddonUserController::list',    ['filter' => 'permission:profile:view']);
    $routes->get('addon/foruser/(:num)',    'AddonUserController::forUser/$1'); // AJAX — no extra perm needed
    $routes->get('addon/add/(:num)',        'AddonUserController::add/$1',  ['filter' => 'permission:profile:edit']);
    $routes->post('addon/store',            'AddonUserController::store',   ['filter' => 'permission:profile:edit']);
    $routes->get('addon/view/(:num)',       'AddonUserController::view/$1', ['filter' => 'permission:profile:view']);
    $routes->post('addon/approve',          'AddonUserController::approve', ['filter' => 'permission:profile:edit']);
    $routes->post('addon/reject',           'AddonUserController::reject',  ['filter' => 'permission:profile:edit']);
    $routes->post('addon/delete',           'AddonUserController::delete',  ['filter' => 'permission:profile:edit']);
    $routes->post('addon/records',          'AddonUserController::records', ['filter' => 'permission:profile:view']);
});

// ════════════════════════════════════════════════════════════════════════════
// NOTIFICATIONS — admin composer + user feed + cron entry
// ════════════════════════════════════════════════════════════════════════════
//

// User-facing (any logged-in user)
$routes->get( 'notifications',                 'NotificationController::userIndex');
$routes->get( 'notifications/feed',            'NotificationController::feed');
$routes->get( 'notifications/unreadCount',     'NotificationController::unreadCount');
$routes->post('notifications/markRead/(:num)', 'NotificationController::markRead/$1');
$routes->post('notifications/markAllRead',    'NotificationController::markAllRead');
 
// Cron entry — token-authenticated, NOT session. Set NOTIFICATION_CRON_TOKEN
// in .env to a long random secret. Production cron entry:
//   curl -s "https://test.grandsapphiregroup.com/cron/notifications/dailyReminders?token=XYZ" > /dev/null
$routes->get('cron/notifications/dailyReminders', 'NotificationController::cronDailyReminders');

// Ranks Management (requires specific permissions for 'ranks' module)
$routes->group('ranks', ['filter' => ['auth', 'permission:ranks:view']], function($routes) {
    $routes->get('/', 'RankController::index');
    $routes->get('create', 'RankController::create', ['filter' => 'permission:ranks:create']);
    $routes->post('store', 'RankController::store', ['filter' => 'permission:ranks:create']);
    $routes->get('edit/(:num)', 'RankController::edit/$1', ['filter' => 'permission:ranks:edit']);
    $routes->put('update/(:num)', 'RankController::update/$1', ['filter' => 'permission:ranks:edit']);
    // $routes->delete('delete/(:num)', 'RankController::delete/$1', ['filter' => 'permission:ranks:delete']);
    $routes->get('rankandrewards', 'RankController::rankandrewards', ['filter' => 'permission:ranks:view']);
    $routes->get('ranksupdate', 'RankController::runAutoUpgrade', ['filter' => 'permission:ranks:view']);
});

// User Rank Values Management (moved to here to ensure it is matched before the catch-all)
$routes->group('userranks', ['filter' => ['auth', 'permission:user_ranks:view']], function($routes) {
    $routes->get('/', 'UserRanksController::index');
    $routes->get('create', 'UserRanksController::create', ['filter' => 'permission:user_ranks:create']);
    $routes->post('store', 'UserRanksController::store', ['filter' => 'permission:user_ranks:create']);
    $routes->get('edit/(:num)', 'UserRanksController::edit/$1', ['filter' => 'permission:user_ranks:edit']);
    $routes->post('update/(:num)', 'UserRanksController::update/$1', ['filter' => 'permission:user_ranks:edit']);
    $routes->post('delete/(:num)', 'UserRanksController::delete/$1', ['filter' => 'permission:user_ranks:delete']);
});


// Project Rank Values Management (requires specific permissions for 'project_ranks' module)
$routes->group('projectranks', ['filter' => ['auth', 'permission:project_ranks:view']], function($routes) {
    $routes->get('create', 'ProjectRankController::create', ['filter' => 'permission:project_ranks:create']);
    $routes->post('store', 'ProjectRankController::store', ['filter' => 'permission:project_ranks:create']);
});

// Project Registry Management 
$routes->group('registry', ['filter' => ['auth', 'permission:registry:view']], function($routes) {
    $routes->get('upload', 'PropertiesController::create', ['filter' => 'permission:registry:create']);
    $routes->post('registryslot', 'PropertiesController::store', ['filter' => 'permission:registry:create']);
    $routes->post('registrydoc', 'PropertiesController::registryDoc', ['filter' => 'permission:registry:create']);
    $routes->get('download-pdf', 'RegistryController::downloadPdf');
});

// --- Application Settings Management Routes ---
$routes->group('settings', ['filter' => ['auth', 'permission:settings:manage']], function($routes) {
    // R - Display Settings Dashboard
    $routes->get('appsettings', 'SettingController::index', ['filter' => 'permission:settings:view']); 
    $routes->get('mailsettings', 'SettingController::emailSettings', ['filter' => 'permission:settings:view']); 
    // Route to handle the form submission and update database settings
    $routes->post('email/update', 'SettingController::updateEmailSettings', ['as' => 'SettingController::updateEmailSettings']);
    // U - Toggle Setting via POST
    $routes->post('toggle', 'SettingController::toggleSetting', ['as' => 'SettingController::toggleSetting']);
    // Inside settings group (prefix 'settings' → /settings/update-broker-fee)
    $routes->post('update-broker-fee', 'SettingController::updateBrokerFee');
});


// --- Property CRUD Routes ---
$routes->group('properties', ['filter' => ['auth', 'permission:property-manage:view']], function($routes) {
    $routes->get('getproject/(:num)', 'PropertyController::getProject');
    $routes->get('purchase', 'PropertyController::purchaseProperty'); // Requires Properties:view
    $routes->get('listbyuser/(:num)', 'PropertyController::listByUser/$1'); // Requires Properties:view
    $routes->post('update/(:num)', 'PropertyController::update/$1', ['filter' => 'permission:property-manage:edit']);
    $routes->get('purchasehistory', 'PropertyController::purchaseHistory', ['filter' => 'permission:property-manage:view']);
    $routes->get('userpurchasehistory/(:num)', 'PropertyController::userPurchaseHistory/$1', ['filter' => 'permission:property-manage:view']);
    $routes->match(['GET', 'POST'], 'registryprocess', 'PropertyController::registryProcess', ['filter' => 'permission:property-manage:view']);
    $routes->get('registryprocess/(:num)/(:num)', 'PropertyController::registryProcess/$1/$2', ['filter' => 'permission:property-manage:view']);
    $routes->get('agreementprocess', 'PropertyController::agreementProcess', ['filter' => 'permission:property-manage:view']);    
    $routes->get('soldlist', 'PropertyController::SoldPropertyList', ['filter' => 'permission:property-manage:view']);     
    $routes->get('uploadregistryForm', 'PropertyController::uploadRegistryForm', ['filter' => 'permission:property-manage:view']);
    $routes->get('uploadregistry', 'PropertyController::uploadRegistry', ['filter' => 'permission:property-manage:Update']);
    $routes->get('setregistryslots', 'PropertyController::setRegistrySlot', ['filter' => 'permission:property-manage:view']);
    $routes->post('registryslot', 'PropertyController::registrySlot', ['filter' => 'permission:property-manage:create']);
    // $routes->match(['GET', 'POST'], 'registryprocess', 'PropertyController::registryProcess');
    // $routes->get('registryprocess/(:num)/(:num)', 'PropertyController::registryProcess/$1/$2');
    $routes->get('approved-bookings', 'RegistryController::approvedBookings');
        
});

// API Routes
// Apply both filters to the API group: 'cors' handles preflight, 'api_guard' checks the key
$routes->group('api/v1', ['namespace' => 'App\Controllers\Api', 'filter' => 'cors'], function($routes) {
    
    // 1. Intercept preflight OPTIONS handshakes right here so they don't fall down into the catch-all (:any)
    $routes->options('projects/pricing/(:num)', function() {
        return service('response')->setStatusCode(200);
    });

    // 2. The standard secure data retrieval tunnel endpoint
    $routes->get('projects/pricing/(:num)', 'ProjectController::getPricing/$1', ['filter' => 'api_guard']);
    
});


// Route for the Registry Calendar and the AJAX endpoint
$routes->group('registry', function($routes) {
    // 1. BASE LOAD ROUTE: Handles /registry/calendar
    $routes->get('calendar', 'RegistryController::calendar', 
        ['as' => 'registry_calendar_base']);

    // 2. PREVIOUS NAVIGATION ROUTE: Handles /registry/calendar/prev/2025/11
    $routes->get('calendar/prev/(:num)/(:num)', 'RegistryController::previousMonthCalendar/$1/$2');
    $routes->get('approveslots', 'RegistryController::approveSlots');

    // 3. NEXT NAVIGATION ROUTE: Handles /registry/calendar/next/2025/11
    $routes->get('calendar/next/(:num)/(:num)', 'RegistryController::nextMonthCalendar/$1/$2');

    // 4. Handle AJAX request (Keep this)
    $routes->post('toggle-availability', 'RegistryController::toggleAvailability', 
        ['as' => 'RegistryController::toggleAvailability']);
    $routes->post('approveBooking', 'RegistryController::approveBooking');
    $routes->get('approvedbookings', 'RegistryController::approvedBookings');
    $routes->get('processedbookings', 'RegistryController::processedBookings');
    $routes->get('cancelledbookings', 'RegistryController::cancelledBookings');
    $routes->get('registrydoc', 'RegistryController::registryDoc');
    $routes->post('rescheduleBooking', 'RegistryController::rescheduleBooking');
    $routes->get('markMissedBookings', 'RegistryController::markMissedBookings');
});

// --- Payments CRUD Routes ---
$routes->group('payments', ['filter' => ['auth', 'permission:payment-manage:view']], function($routes) {
    $routes->get('(:num)', 'PaymentController::index/$1'); // List payments for a specific sale
    $routes->get('create/(:num)', 'PaymentController::create/$1', ['filter' => 'permission:payment-manage:create']); // Add a payment for a specific sale
    $routes->post('store', 'PaymentController::store', ['filter' => 'permission:payment-manage:create']);
    $routes->post('createpayment', 'PaymentController::createPayment', ['filter' => 'permission:payment-manage:create']); 
    $routes->post('applydisc', 'PaymentController::applyDiscount', ['filter' => 'permission:payment-manage:create']); 
    $routes->get('delete/(:num)', 'PaymentController::delete/$1', ['filter' => 'permission:payment-manage:delete']);
    $routes->get('acknowledge', 'PaymentController::acknowlegdeSale', ['filter' => 'permission:payment-manage:view']);
    $routes->get('getdetails/(:num)', 'PaymentController::getDetails/$1', ['filter' => 'permission:payment-manage:view']);
    $routes->match(['GET', 'POST'], 'paynow', 'PaymentController::payNow', ['filter' => 'permission:payment-manage:view']);
    // Pay Now flow (top-up payments against an existing sale_id with pending balance)
    $routes->get ('pay-now/(:any)',     'PaymentController::payNow/$1',     ['filter' => 'permission:payment-manage:view']);
    $routes->post('topup-initiate',     'PaymentController::topupInitiate', ['filter' => 'permission:payment-manage:view']);
    $routes->post('topup-callback',     'PaymentController::topupCallback', ['filter' => 'permission:payment-manage:view']);
    $routes->post('topup-manual',       'PaymentController::topupManual',   ['filter' => 'permission:payment-manage:view']);
    
    $routes->get('getpaydetails/(:any)', 'PaymentController::getPaymentDetails/$1', ['filter' => 'permission:payment-manage:view']);
    $routes->get('received', 'PaymentController::paymentReceived', ['filter' => 'permission:payment-manage:view']);
    $routes->get('receivedhistory', 'PaymentController::paymentReceivedHistory', ['filter' => 'permission:payment-manage:view']);
    $routes->get('salesledger', 'PaymentController::salesLedger', ['filter' => 'permission:payment-manage:view']);
    $routes->get('rejecthistory', 'PaymentController::paymentRejectHistory', ['filter' => 'permission:payment-manage:view']);
    $routes->get('sent', 'PaymentController::paymentSent', ['filter' => 'permission:payment-manage:view']);
    $routes->get('senthistory', 'PaymentController::paymentSentHistory', ['filter' => 'permission:payment-manage:view']);
    $routes->get('approve', 'PaymentController::approvePayment', ['filter' => 'permission:payment-manage:view']);
    $routes->get('history', 'PaymentController::paymentHistory', ['filter' => 'permission:payment-manage:view']);
    $routes->post('markverified', 'PaymentController::markVerifiedPayment', ['filter' => 'permission:payment-manage:create']);
    $routes->post('markpartpayment', 'PaymentController::markPartsPayment', ['filter' => 'permission:payment-manage:create']);
    $routes->post('markbogus', 'PaymentController::markBogussPayment', ['filter' => 'permission:payment-manage:create']);
    $routes->get('creditnotes', 'PaymentController::creaditNotes', ['filter' => 'permission:payment-manage:view']);
    $routes->post('createnewcreditnote', 'PaymentController::createNewCN', ['filter' => 'permission:payment-manage:create']);
    $routes->get('getincomes/(:num)', 'PaymentController::getIncomes/$1');
    $routes->post('markTdsPaid', 'PaymentController::markTdsPaid');
    $routes->post('sendRejectionReminder/(:num)', 'PaymentController::sendRejectionReminder/$1');
    $routes->get('reupload', 'PaymentController::reupload');
    $routes->post('processReupload', 'PaymentController::processReupload');
    $routes->post('applyroi', 'PaymentController::applyRoi'); 
    $routes->get ('roi-codes',               'PaymentController::roiCodesList',   ['filter' => 'permission:roi-manage:view']);
    $routes->get ('roi-codes/new',           'PaymentController::roiCodesNew',    ['filter' => 'permission:roi-manage:view']);
    $routes->post('roi-codes/store',         'PaymentController::roiCodesStore',  ['filter' => 'permission:roi-manage:view']);
    $routes->get ('roi-codes/edit/(:num)',   'PaymentController::roiCodesEdit/$1',   ['filter' => 'permission:roi-manage:view']);
    $routes->post('roi-codes/update/(:num)', 'PaymentController::roiCodesUpdate/$1', ['filter' => 'permission:roi-manage:view']);
    $routes->post('roi-codes/delete/(:num)', 'PaymentController::roiCodesDelete/$1', ['filter' => 'permission:roi-manage:view']);
    $routes->post('roi-codes/toggle',        'PaymentController::roiCodesToggle',    ['filter' => 'permission:roi-manage:view']);
    $routes->post('initiate-gateway',  'PaymentController::initiateGatewayPayment');
    $routes->post('gateway-callback',  'PaymentController::gatewayCallback');
    $routes->get('gateway-return',    'PaymentController::gatewayReturn');
    $routes->post('savetdschallan',    'PaymentController::saveTdsChallan');
    $routes->get('gettdsdetails/(:num)',    'PaymentController::getTdsDetails/$1');
    $routes->post('verifytds',    'PaymentController::verifyTds');
    //Razorpay
    $routes->post('initiate-gateway',  'PaymentController::initiateGatewayPayment');
    $routes->post('gateway-callback',  'PaymentController::gatewayCallback');
    $routes->post('gateway-webhook',   'PaymentController::gatewayWebhook');
    $routes->get ('gateway-pending',        'PaymentController::gatewayPendingList');
    $routes->post('gateway-reconcile',      'PaymentController::gatewayReconcile');
    $routes->post('gateway-mark-abandoned', 'PaymentController::gatewayMarkAbandoned');
    // User-dismissed-modal → mark their own pending row Abandoned (session-auth, in controller)
    $routes->post('gateway-abandon',        'PaymentController::gatewayAbandon');
    $routes->get('gateway-diag', 'PaymentController::gatewayDiag');     //Only for testing.
});

// Stale-pending sweep (token-auth, called by cron). Marks gateway-Pending
// rows older than PAYMENT_PENDING_STALE_MINUTES as Abandoned. Catches the
// "user closed the tab without paying" case the modal dismiss can't.
$routes->get('cron/payments/abandonStale', 'PaymentController::cronAbandonStale');

// RoI Code CRUD (admin panel)
// $routes->group('roi-codes', ['filter' => ['auth', 'permission:roi-manage:view']], function($routes) {
//     $routes->get ('/',               'PaymentController::roiCodesList');
//     $routes->get ('new',           'PaymentController::roiCodesNew');
//     $routes->post('store',         'PaymentController::roiCodesStore');
//     $routes->get ('edit/(:num)',   'PaymentController::roiCodesEdit/$1');
//     $routes->post('update/(:num)', 'PaymentController::roiCodesUpdate/$1');
//     $routes->post('delete/(:num)', 'PaymentController::roiCodesDelete/$1');
//     $routes->post('toggle',        'PaymentController::roiCodesToggle');   // AJAX
// });

// --- Team CRUD Routes ---
$routes->group('team', ['filter' => ['auth', 'permission:team-manage:view']], function($routes) {
    $routes->get('direct', 'TeamController::index'); 
    $routes->get('leaderboard', 'TeamController::myLeaderBoard', ['filter' => 'permission:team-manage:view']);
    $routes->get('unpaid', 'TeamController::myUnPaid', ['filter' => 'permission:team-manage:view']);
    // Add this in app/Config/Routes.php
    // $routes->get('api/network/tree/(:segment)', 'NetworkController::getTree/$1', ['filter' => ['auth', 'permission:[team-manage:view]']]);
    $routes->get('teamtree', 'TeamController::viewTree', ['filter' => ['auth', 'permission:[team-manage:view]']]);
    $routes->get('usertreview/(:segment)', 'TeamController::userTreeView/$1', ['filter' => ['auth', 'permission:[team-manage:view]']]);

});

// --- Income CRUD Routes ---
$routes->group('income', ['filter' => ['auth', 'permission:income-manage:view']], function($routes) {
    $routes->get('directincome', 'IncomeController::directIncome'); 
    $routes->get('passupincome', 'IncomeController::passUpIncome', ['filter' => 'permission:income-manage:view']);
    $routes->get('rankupgrade', 'IncomeController::rankIncome', ['filter' => 'permission:income-manage:view']);
    $routes->get('lifetimeincome', 'IncomeController::lifetimeIncome', ['filter' => 'permission:income-manage:view']);
     $routes->get('admindirectincome', 'IncomeController::adminDirectIncome'); 
    $routes->get('adminpassupincome', 'IncomeController::adminPassUpIncome', ['filter' => 'permission:income-manage:view']);
    $routes->get('adminrankincome', 'IncomeController::adminRankIncome', ['filter' => 'permission:income-manage:view']);
    $routes->get('adminlti', 'IncomeController::adminLifetimeIncome', ['filter' => 'permission:income-manage:view']);
    $routes->get('genlti', 'IncomeController::generateLTI', ['filter' => 'permission:income-manage:view']);
    $routes->get('updinc/(:num)', 'IncomeController::updInc/$1', ['filter' => 'permission:income-manage:view']);
});

// --- Income CRUD Routes ---
// $routes->group('coupons', ['filter' => ['auth', 'permission:coupon-manage:view']], function($routes) {
//     $routes->get('/', 'CouponController::index');       // List (READ)
//     $routes->get('new', 'CouponController::create', ['filter' => 'permission:coupon-manage:view']);    // Create Form (CREATE)
//     $routes->post('store', 'CouponController::store', ['filter' => 'permission:coupon-manage:create']);  // Store (CREATE)
//     $routes->get('edit/(:num)', 'CouponController::edit/$1', ['filter' => 'permission:coupon-manage:edit']);    // Edit Form (UPDATE)
//     $routes->post('update/(:num)', 'CouponController::update/$1', ['filter' => 'permission:coupon-manage:update']); // Update (UPDATE)
//     // $routes->get('delete/(:num)', 'CouponController::delete/$1', ['filter' => 'permission:coupon-manage:delete']);  // Delete (DELETE)
// });

// Coupon Management (requires specific permissions for 'Coupon' module)
$routes->group('coupons', ['filter' => ['auth', 'permission:coupons:view']], function($routes) {
    $routes->get('/', 'CouponController::index');
    $routes->get('new', 'CouponController::create', ['filter' => 'permission:coupon:view']);    // Create Form (CREATE)
    $routes->post('store', 'CouponController::store', ['filter' => 'permission:coupon:create']);  // Store (CREATE)
    $routes->get('edit/(:num)', 'CouponController::edit/$1', ['filter' => 'permission:coupon:edit']);    // Edit Form (UPDATE)
    $routes->post('update/(:num)', 'CouponController::update/$1', ['filter' => 'permission:coupon:update']); // Update (UPDATE)
    $routes->get('get_last_code', 'CouponController::get_last_code', ['filter' => 'permission:coupon:view']); // Update (UPDATE)
    $routes->post('generate', 'CouponController::generate', ['filter' => 'permission:coupon:create']); // Update (UPDATE)
    $routes->get('search-user', 'CouponController::searchUser');
});

//Withdrawal Routs
$routes->group('withdrawals', ['filter' => ['auth', 'permission:withdrawal:view']], function($routes) {
    $routes->get('pending', 'WithdrawalController::index'); // Requires withdrawal:view. Give list of all withdrawals
    // $routes->get('user/(:num)', 'WithdrawalController::viewUserWithdrawals', ['filter' => 'permission:withdrawal:view']);     //calling the VIEW to show user withdrawals
    // $routes->post('newrequest', 'WithdrawalController::newWithdrawalRequest', ['filter' => 'permission:withdrawal:view']);     //Creating a new withdrawal
    // $routes->get('completed', 'WithdrawalController::completedWithdrawal', ['filter' => 'permission:withdrawal:view']);
    // $routes->get('approved', 'WithdrawalController::approvedWithdrawal', ['filter' => 'permission:withdrawal:view']);
    // $routes->get('aaprove', 'WithdrawalController::approveWithdrawal', ['filter' => 'permission:withdrawal:view']);
    // $routes->get('ma/(:any)', 'WithdrawalController::ma/$1', ['filter' => 'permission:withdrawal:view']);
    // Withdrawal Routes
    $routes->get('/', 'WithdrawalController::index');
    $routes->get('approved', 'WithdrawalController::approvedWithdrawal');
    $routes->get('completed', 'WithdrawalController::completedWithdrawal');
    $routes->get('generateInvoicePdf/(:num)', 'WithdrawalController::generateInvoicePdf/$1');

    // This is the specific route fixing your 404 error for the modal submission
    $routes->post('newWithdrawalRequest', 'WithdrawalController::newWithdrawalRequest');
    $routes->get('newWithdrawalRequest', 'WithdrawalController::newWithdrawalRequest'); // In case it's accessed via URL directly

    // Other supporting routes for the controller
    $routes->match(['GET', 'POST'], 'withdrawals/edit/(:num)', 'WithdrawalController::edit/$1');
    $routes->get('ma/(:num)', 'WithdrawalController::ma/$1');
    $routes->get('getDetails/(:num)', 'WithdrawalController::getDetails/$1');
    $routes->post('processRequest/(:num)', 'WithdrawalController::processRequest/$1');
    $routes->post('completeWithdrawal/(:num)', 'WithdrawalController::completeWithdrawal/$1');
    $routes->get('downloadPdf/(:num)', 'WithdrawalController::downloadPdf/$1');
    
    
});


// --- Projects CRUD Routes ---
// $routes->group('projects', ['filter' => ['auth', 'permission:project-manage:view']], function($routes) {
//     $routes->get('list', 'ProjectController::list');
//     $routes->get('create', 'ProjectController::index', ['filter' => 'permission:project-manage:create']);
//     $routes->post('store', 'ProjectController::create', ['filter' => 'permission:project-manage:create']);
//     $routes->get('show/(:num)', 'ProjectController::getPropertyCost/$1', ['filter' => 'permission:project-manage:view']);
//     $routes->get('update/(:num)', 'ProjectController::update/$1', ['filter' => 'permission:project-manage:edit']);
//     $routes->post('update/(:num)', 'ProjectController::update/$1', ['filter' => 'permission:project-manage:edit']);
//     $routes->get('getproject/(:num)', 'ProjectController::getProjectDetails/$1', ['filter' => 'permission:project-manage:view']);
// });
$routes->group('projects', ['filter' => ['auth', 'permission:project-manage:view']], function($routes) {
    // 1. List View
    $routes->get('list', 'ProjectController::list');

    // 2. Create View (Shows the empty form)
    $routes->get('create', 'ProjectController::index', ['filter' => 'permission:project-manage:create']);

    // 3. Store/Update Logic (POST)
    // We update this to allow an optional (:num) so that one method handles both Insert and Update
    $routes->post('store/(:num)?', 'ProjectController::create/$1', ['filter' => 'permission:project-manage:create']);

    // 4. Show Details (Main display with dynamic pricing calculation)
    $routes->get('show/(:num)', 'ProjectController::getPropertyCost/$1', ['filter' => 'permission:project-manage:view']);

    // 5. Update View (GET - Shows the form with existing data)
    $routes->get('update/(:num)', 'ProjectController::update/$1', ['filter' => 'permission:project-manage:edit']);
    
    // Note: The POST for update now points to 'store/ID' in the form action, 
    // so we don't strictly need a separate POST update route unless you prefer it.

    // 6. JSON API for Project Details
    $routes->get('getproject/(:num)', 'ProjectController::getProjectDetails/$1', ['filter' => 'permission:project-manage:view']);
    
    // 7. Delete (If needed)
    $routes->get('delete/(:num)', 'ProjectController::delete/$1', ['filter' => 'permission:project-manage:edit']);
});

// User Bank Account Management (requires specific permissions for 'userbank' module)
$routes->group('userbank', ['filter' => ['auth', 'permission:userbank:view']], function($routes) {
    $routes->get('/', 'UserBankController::index'); // Requires userbank:view
    $routes->get('create', 'UserBankController::create', ['filter' => 'permission:userbank:create']); // Requires userbank:create
    $routes->post('store', 'UserBankController::store', ['filter' => 'permission:userbank:create']); // Requires userbank:create
    $routes->get('edit/(:num)', 'UserBankController::edit/$1', ['filter' => 'permission:userbank:edit']); // Requires userbank:edit
    $routes->put('update/(:num)', 'UserBankController::update/$1', ['filter' => 'permission:userbank:edit']); // Requires userbank:edit
    $routes->put('updbankdefault/(:num)', 'UserBankController::updbankdefault/$1', ['filter' => 'permission:userbank:edit']); // Requires userbank:edit
    $routes->delete('delete/(:num)', 'UserBankController::delete/$1', ['filter' => 'permission:userbank:delete']); // Requires userbank:delete
    $routes->post('storeFromModal', 'UserBankController::storeFromModal');
});

// --- Banner Management CRUD Routes ---
$routes->group('banners', ['filter' => ['auth', 'permission:banner-manage:view']], function($routes) {
    $routes->get('/', 'BannerController::index'); 
    $routes->get('create', 'BannerController::create', ['filter' => 'permission:banner-manage:create']);
    $routes->post('store', 'BannerController::store', ['filter' => 'permission:banner-manage:create']);
    $routes->get('edit/(:num)', 'BannerController::edit/$1', ['filter' => 'permission:banner-manage:edit']);
    $routes->post('store', 'BannerController::store', ['filter' => 'permission:banner-manage:edit']); // Store handles both create and edit POST
    $routes->get('delete/(:num)', 'BannerController::delete/$1', ['filter' => 'permission:banner-manage:delete']);
});

// System Settings (requires specific permissions for 'settings' module)
$routes->group('settings', ['filter' => ['auth', 'permission:userbank:view']], function($routes) {
    $routes->get('/', 'SettingsController::index'); // Requires userbank:view
    $routes->get('setemail', 'SettingsController::setEmail', ['filter' => 'permission:settings:create']); 
    $routes->post('storeemail', 'SettingsController::storeEmail', ['filter' => 'permission:settings:create']); 
    $routes->put('setmode', 'SettingsController::setMaintenance', ['filter' => 'permission:settings:edit']); //Manage Maintenance Mode
    $routes->get('edit/(:num)', 'SettingsController::edit/$1', ['filter' => 'permission:settings:edit']); 
    $routes->put('update/(:num)', 'SettingsController::update/$1', ['filter' => 'permission:settings:edit']); 
    $routes->post('update-tax', 'SettingController::updateTaxSettings');
    $routes->get('companysettings', 'CompanySettingController::index');
    $routes->post('companysettings/update', 'CompanySettingController::updateGeneral');
    $routes->post('companysettings/addaddress', 'CompanySettingController::addAddress');
    $routes->get('companysettings/deleteaddress/(:num)', 'CompanySettingController::deleteAddress/$1');
    $routes->post('companysettings/addbank', 'CompanySettingController::addBankAccount');
    $routes->get('companysettings/activatebank/(:num)', 'CompanySettingController::activateBank/$1');
    $routes->get('companysettings/deletebank/(:num)', 'CompanySettingController::deleteBank/$1');
});

// Role Management Routes (requires specific permissions for 'roles' module)
$routes->group('roles', ['filter' => ['auth', 'permission:roles:view']], function($routes) {
    $routes->get('/', 'RoleController::index'); // Requires roles:view
    $routes->get('create', 'RoleController::create', ['filter' => 'permission:roles:create']); // Requires roles:create
    $routes->post('store', 'RoleController::store', ['filter' => 'permission:roles:create']); // Requires roles:create
    $routes->get('edit/(:num)', 'RoleController::edit/$1', ['filter' => 'permission:roles:edit']); // Requires roles:edit
    $routes->put('update/(:num)', 'RoleController::update/$1', ['filter' => 'permission:roles:edit']); // Requires roles:edit
    $routes->delete('delete/(:num)', 'RoleController::delete/$1', ['filter' => 'permission:roles:delete']); // Requires roles:delete
});

// Permissions Management Routes (requires specific permissions for 'permissions' module)
$routes->group('permissions', ['filter' => ['auth', 'permission:permissions:view']], function($routes) {
    $routes->get('/', 'PermissionController::index'); // Requires permissions:view
    $routes->post('update', 'PermissionController::updatePermission', ['filter' => 'permission:permissions:edit']); // Requires permissions:edit (for AJAX)
});



// Activity Logs (requires specific permissions for 'activity_logs' module)
$routes->group('activity-logs', ['filter' => ['auth', 'permission:activity_logs:view']], function($routes) {
    $routes->get('/', 'ActivityLogController::index'); // Requires activity_logs:view
});



// --- New Routes for DataTables Server-Side Processing ---
$routes->group('datatables', function($routes) {
    // Route to show the DataTables page
    $routes->get('/', 'DataTablesController::index');
    // Route for the AJAX call to get the data
    $routes->post('records', 'DataTablesController::getRecords');
});



// --- Sales CRUD Routes ---
$routes->group('sales', ['filter' => ['auth', 'permission:sale-manage:view']], function($routes) {
    $routes->get('/', 'SaleController::index');
    $routes->get('create', 'SaleController::create', ['filter' => 'permission:sale-manage:create']);
    $routes->post('store', 'SaleController::store', ['filter' => 'permission:sale-manage:create']);
    $routes->get('delete/(:num)', 'SaleController::delete/$1', ['filter' => 'permission:sale-manage:delete']);
});


$routes->get('a/(:segment)', 'ProfileController::redirectTyped/a/$1');
$routes->get('b/(:segment)', 'ProfileController::redirectTyped/b/$1');

// Handle redirection for a short URL (this should be the last route to catch any short codes)
// This route should remain public as anyone should be able to access a shortened URL.
$routes->get('(:any)', 'ProfileController::redirect/$1');