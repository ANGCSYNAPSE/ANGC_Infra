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
$routes->get('/auth-status', 'FrontController::authStatus'); // lets the static home page show Login / Dashboard
$routes->get('/tnc', 'FrontController::tnc');
$routes->get('/privacy', 'FrontController::privacy');
$routes->get('/cookie-policy', 'FrontController::cookiePolicy');
// P1b — checkout-first entry (public): lite form → provisional investor → purchase.
$routes->get('buy', 'CheckoutController::start');
$routes->get('buy/(:num)', 'CheckoutController::start/$1');
$routes->post('buy/begin', 'CheckoutController::begin');
// P1b-2 — magic link back in (no password yet) + request a fresh link.
$routes->get('complete-profile', 'CheckoutController::resendForm');
$routes->post('complete-profile/send', 'CheckoutController::resendLink');
// P1b-3 — guided finish-your-account page + first-password. MUST be declared
// before the (:segment) token route below, or they'd be read as tokens.
$routes->get('complete-profile/setup', 'CheckoutController::setup');
$routes->post('complete-profile/password', 'CheckoutController::savePassword');
$routes->get('complete-profile/(:segment)', 'CheckoutController::resume/$1');
$routes->get('/projects', 'FrontController::projects');
// Public project detail page — three design variants for review. Kept at a
// single URL segment because the frontend partials use relative asset paths.
$routes->get('project-a', 'FrontController::project/a');
$routes->get('project-b', 'FrontController::project/b');
$routes->get('project-c', 'FrontController::project/c');
// Canonical public plotting project page.
$routes->get('nivara-grand', 'FrontController::project');
$routes->get('/contact', 'FrontController::contact');
$routes->post('/contact/send', 'FrontController::submitContact');
$routes->post('/api/inquiry', 'FrontController::submitInquiry'); // home-page "Initiate Conversation" modal -> CRM lead (JSON, CSRF-exempt via api/*)
$routes->get('/faq', 'FrontController::faq');
$routes->get('/test', 'FrontController::test');
$routes->get('/refund', 'FrontController::refund');
$routes->get('/cancellation', 'FrontController::cancellation');

// Authentication Routes
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::authenticate');
// Dedicated ADMIN login (separate from the member login). Public routes,
// outside the filtered 'admin' group, so they're reachable without auth.
$routes->get('/admin/login', 'AuthController::adminLogin');
$routes->post('/admin/login', 'AuthController::adminAuthenticate');
$routes->get('/logout', 'AuthController::logout');
$routes->get('/register', 'AuthController::register'); // New registration route (GET for form)
// $routes->get('/register/(:any)', 'AuthController::registerref/$1'); // New registration route (GET for form)
$routes->post('/registerref', 'AuthController::registerref'); // New registration route (POST for form)
// Fresh CSRF token for a registration form whose POST reply never arrived.
// GET, so asking for it never rotates the token it reports.
$routes->get('/register-csrf', 'AuthController::registerCsrf');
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
    // $routes->get('updateranks', 'AdminController::updateRanksView', ['filter' => 'permission:admin:view']);     // DISABLED — Ranks & Rewards updates hidden for now (direct URL now 404s)
    $routes->get('generateteamtotal', 'AdminController::generateTeamTotal', ['filter' => 'permission:admin:view']);
    $routes->get('generateuserteamtotal/(:segment)', 'NetworkController::generateUserTeamTotal/$1', ['filter' => ['auth', 'permission:admin:view']]);
    $routes->get('backup', 'AdminController::backup');
    $routes->get('credit-notes', 'CreditNoteController::index'); // List all notes
    $routes->get('credit-notes/new', 'CreditNoteController::new', ['filter' => 'permission:credit_note:create']);
    $routes->post('credit-notes/create', 'CreditNoteController::create', ['filter' => 'permission:credit_note:create']);
    // $routes->post('genlti', 'AdminController::distributeLifetimeIncome', ['filter' => 'permission:admin:view']); // DISABLED — lifetime income generation stopped
    // Admin-facing (session-authenticated; controller also verifies role=admin)
    $routes->get( 'notifications',           'NotificationController::adminIndex');
    $routes->post('notifications/send',      'NotificationController::send');
    $routes->get( 'notifications/preview',   'NotificationController::preview');
 
    
});

//Maintenance Mode
$routes->get('maintenance', 'MaintenanceController::index');
$routes->get('maintenance/status', 'MaintenanceController::status');
$routes->set404Override('App\\Controllers\\ErrorController::show404');

// Credit-note expiry is now a Spark command: `php spark notes:expire`
// (see app/Commands/NotesExpire.php). The old HTTP route below pointed at
// App\Controllers\Admin\CreditNoteController, which is unreachable due to a
// PSR-4 namespace/path mismatch, so it never actually ran. Kept commented for
// reference — schedule the CLI command via cron instead.
// $routes->get('cron/process-expired-notes/(:any)', 'Admin\CreditNoteController::processExpiredNotes/$1');

// Dashboard (requires login and view permission for dashboard module)
// $routes->get('/dashboard', 'DashboardController::index', ['filter' => ['auth', 'permission:dashboard:view']]);
$routes->group('dashboard', function($routes) {
    $routes->get('/', 'DashboardController::index', ['filter' => ['auth', 'permission:dashboard:view']]);
    $routes->get('duestate', 'DashboardController::dueState', ['filter' => ['auth', 'permission:dashboard:view']]);
    $routes->get('getCreditNotes', 'DashboardController::getCreditNotes');
    $routes->get('getUpcomingPayments',  'DashboardController::getUpcomingPayments');
    $routes->post('sendPaymentReminder', 'DashboardController::sendPaymentReminder');
});

// Add this in app/Config/Routes.php
$routes->get('api/network/tree/(:segment)', 'NetworkController::getTree/$1', ['filter' => ['auth', 'network', 'permission:network:view']]);
$routes->get('network/view/(:segment)', 'NetworkController::viewTree/$1', ['filter' => ['auth', 'network', 'permission:network:view']]);

// User Management Routes (requires specific permissions for 'users' module)
$routes->group('users', ['filter' => ['auth', 'permission:users:view']], function($routes) {
    $routes->get('/', 'UserController::index'); // Requires users:view
    $routes->get('create', 'UserController::create', ['filter' => 'permission:users:create']); // Requires users:create
    $routes->post('store', 'UserController::store', ['filter' => 'permission:users:create']); // Requires users:create
    $routes->get('edit/(:num)', 'UserController::edit/$1', ['filter' => 'permission:users:edit']); // Requires users:edit
    $routes->put('update/(:num)', 'UserController::update/$1', ['filter' => 'permission:users:edit']); // Requires users:edit
    $routes->delete('delete/(:num)', 'UserController::delete/$1', ['filter' => 'permission:users:delete']); // Requires users:delete
    $routes->post('archive/(:num)', 'UserController::archive/$1', ['filter' => 'permission:users:delete']);
    $routes->get('ancestors/(:num)', 'UserController::ancestors/$1', ['filter' => 'permission:users:delete']); // upline picker for archive's commission-reassignment step
    $routes->post('status/(:num)', 'UserController::setStatus/$1', ['filter' => 'permission:users:edit']);
    $routes->get('list', 'UserController::list', ['filter' => 'permission:users:edit']); // Requires users:edit
    $routes->get('list-all', 'UserController::listAll', ['filter' => 'permission:users:edit']); // Requires users:edit — "All Users" (verified + unverified)
    $routes->get('deleted', 'UserController::deleted', ['filter' => 'permission:users:delete']);
    $routes->get('vlist', 'UserController::vlist', ['filter' => 'permission:users:edit']); // Requires users:edit
    // Distinct paths (not ?type=) so the sidebar's active-link highlighter — which
    // compares each link's href to the current URL with only the CURRENT page's
    // query string stripped — can actually tell these apart from plain /vlist.
    $routes->get('vlist/(:segment)', 'UserController::vlist/$1', ['filter' => 'permission:users:edit']);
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
    $routes->post('verify-profile', 'UserController::verifyProfile', ['filter' => 'permission:users:edit']);
    $routes->post('switchtype', 'UserController::switchType', ['filter' => 'permission:users:edit']);   // Investor <-> Broker, pre-payment
    $routes->post('resetpwd', 'UserController::resetPassword', ['filter' => 'permission:users:edit']);  // admin password reset + email
    $routes->post('updusrrank', 'UserController::upgradeUserRank', ['filter' => 'permission:users:edit']); // Requires profile:edit
    $routes->post('downgradeusrrank', 'UserController::downgradeUserRank', ['filter' => 'permission:users:edit']); // Requires profile:edit
    $routes->post('sendfpreminder', 'UserController::sendFirstPaymentReminderEmail', ['filter' => 'permission:users:edit']); // Requires profile:edit
    $routes->post('sendprofilereminder', 'UserController::sendProfileReminder', ['filter' => 'permission:users:edit']); // Requires profile:edit
    $routes->get('getUser/(:num)', 'UserController::getUser/$1');
    $routes->get('checkUnique', 'UserController::checkUnique', ['filter' => 'permission:users:edit']); // AJAX live uniqueness check for edit modal
    $routes->post('updateUser', 'UserController::updateUser');
    $routes->post('verifyUser', 'UserController::verifyUser', ['filter' => 'permission:users:edit']);
    $routes->post('setPartialPayment', 'UserController::setPartialPayment');
});

// User-search endpoint for the admin Notifications composer's "Single User"
// target picker. Placed OUTSIDE the users group on purpose — that group is
// filtered by 'permission:users:view', which admin users may not have even
// though they need this endpoint. The controller method does its own
// admin-role check, so dropping the framework filter is safe.
$routes->get('users/searchActive', 'UserController::searchActive', ['filter' => 'auth']);

// Identity documents and payment receipts, served through an authorisation
// check rather than as plain static files under the document root. The URL
// carries a record reference, never a filename, so there is no path to
// traverse and nothing to enumerate past the viewer's own permissions.
// No route filter is applied, deliberately. PermissionFilter is in audit mode
// (Rbac->enforce is false) and allows everything, so it is not a control today;
// and 'auth' is session-only, which would 401 the mobile app for its OWN
// documents. SecureFileController resolves the viewer from either the session
// or the API bearer token and refuses anything else, so the check lives there
// and holds for both clients.
$routes->group('secure', function($routes) {
    $routes->get('doc/(:num)/(:segment)', 'SecureFileController::doc/$1/$2');
    $routes->get('receipt/(:num)',        'SecureFileController::receipt/$1');
    $routes->get('payment-receipt/(:num)', 'SecureFileController::paymentReceipt/$1');
    $routes->get('payment-invoice/(:num)', 'SecureFileController::paymentInvoice/$1');
    $routes->get('payment-doc/(:num)/(:segment)', 'SecureFileController::paymentDocument/$1/$2');
    $routes->get('gst-pan/(:num)',        'SecureFileController::gstPan/$1');
});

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
    $routes->post('toggleBrokerUrl', 'ProfileController::toggleBrokerUrl', ['filter' => 'permission:profile:edit']); // Admin: grant/revoke Broker URL for an Investor (AJAX)
    $routes->post('toggleCreditNotePermission', 'ProfileController::toggleCreditNotePermission', ['filter' => 'permission:profile:edit']); // Admin: grant/revoke credit-note issuance for a verified user (AJAX)
    $routes->post('toggleRankUpgradePermission', 'ProfileController::toggleRankUpgradePermission', ['filter' => 'permission:profile:edit']); // Admin: grant/revoke downline rank-upgrade rights (AJAX)
    $routes->post('toggleSubBroker', 'ProfileController::toggleSubBroker', ['filter' => 'permission:profile:edit']); // Admin: sub-broker flag (investor) / power to make sub-brokers (broker) (AJAX)
    $routes->post('togglePayWithIncomePermission', 'ProfileController::togglePayWithIncomePermission', ['filter' => 'permission:profile:edit']); // Admin: allow/disallow "Pay with Income" for a user (AJAX)
    $routes->post('saveRefundAdminCharge', 'ProfileController::saveRefundAdminCharge', ['filter' => 'permission:profile:edit']); // Admin: per-member refund admin charge per unit (AJAX)
    $routes->post('toggleRefundRequest', 'ProfileController::toggleRefundRequest', ['filter' => 'permission:profile:edit']); // Admin: allow/disallow refund requests for a user (AJAX)
    $routes->post('toggleOnlineKyc', 'ProfileController::toggleOnlineKyc', ['filter' => 'permission:profile:edit']); // Admin: allow/disallow refund requests for a user (AJAX)
    $routes->post('grantPaymentSchedule', 'ProfileController::grantPaymentSchedule', ['filter' => 'permission:profile:edit']); // Admin: grant a delayed payment (instalment) schedule for an outstanding balance (AJAX)
    $routes->post('revokePaymentSchedule', 'ProfileController::revokePaymentSchedule', ['filter' => 'permission:profile:edit']); // Admin: remove a delayed payment schedule (AJAX)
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
$routes->get( 'notifications/stream',          'NotificationController::stream');
$routes->get( 'notifications/unreadCount',     'NotificationController::unreadCount');
$routes->get( 'notifications/navCounts',       'NotificationController::navCounts');
$routes->post('notifications/markRead/(:num)', 'NotificationController::markRead/$1');
$routes->post('notifications/markAllRead',    'NotificationController::markAllRead');
$routes->post('notifications/delete/(:num)',  'NotificationController::destroy/$1');
$routes->delete('notifications/(:num)',        'NotificationController::destroy/$1');
 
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
    // Browser equivalent of `php spark email:diagnose`, for hosts with no shell.
    // Inside this group, so it inherits auth + permission:settings:manage.
    $routes->get('maildiagnose', 'SettingController::mailDiagnose', ['filter' => 'permission:settings:view']);

    // Payment plan catalogue — PHASE 4 of PAYMENT_PLANS_DESIGN.md. Editing a
    // plan changes what members are quoted, so the write routes require
    // settings:manage (the group filter) rather than settings:view.
    $routes->get('paymentplans',          'PaymentPlanController::index',   ['filter' => 'permission:settings:view']);
    $routes->post('paymentplans/save',    'PaymentPlanController::save');
    $routes->post('paymentplans/toggle',  'PaymentPlanController::toggle');
    $routes->post('paymentplans/delete',  'PaymentPlanController::delete');
    $routes->post('paymentplans/preview', 'PaymentPlanController::preview');
    $routes->post('paymentplans/render-mode', 'PaymentPlanController::renderMode');
    $routes->post('paymentplans/create',      'PaymentPlanController::create');
    $routes->post('paymentplans/stages',      'PaymentPlanController::stages');
    $routes->post('paymentplans/reuse',       'PaymentPlanController::reuse');
    // POST, not GET — this one actually sends a message.
    $routes->post('maildiagnose/send', 'SettingController::mailTestSend', ['filter' => 'permission:settings:view']);
    // Route to handle the form submission and update database settings
    $routes->post('email/update', 'SettingController::updateEmailSettings', ['as' => 'SettingController::updateEmailSettings']);
    // U - Toggle Setting via POST
    $routes->post('toggle', 'SettingController::toggleSetting', ['as' => 'SettingController::toggleSetting']);
    // Inside settings group (prefix 'settings' → /settings/update-broker-fee)
    $routes->post('update-broker-fee', 'SettingController::updateBrokerFee');
    $routes->post('update-lifetime-income-rate', 'SettingController::updateLifetimeIncomeRate');
    $routes->post('update-company-account', 'SettingController::updateCompanyAccountUser');
    $routes->post('recalculate-commissions', 'SettingController::recalculateCommissions');
    // Company default + per-project override for the same key, edited side by
    // side in one row. Only the keys in ProjectSettingService::PER_PROJECT_KEYS
    // are accepted; the controller rejects anything else before writing.
    $routes->post('company-default/update', 'SettingController::updateCompanyDefault');
    $routes->post('project-setting/update', 'SettingController::updateProjectSetting');
    $routes->post('project-setting/clear',  'SettingController::clearProjectSetting');
    // Integrations — WhatsApp API + SMS provider credentials
    $routes->get ('integrations',         'SettingController::integrations', ['filter' => 'permission:settings:view']);
    $routes->post('integrations/whatsapp','SettingController::updateWhatsapp');
    $routes->post('integrations/sms',     'SettingController::updateSms');
    $routes->post('integrations/razorpay','SettingController::updateRazorpay');
    // Create Company / staff users (Accounts A/B, Verifier, Company). Admin-only
    // (enforced in the controller too, since the permission filter is disabled).
    $routes->get('company-users/new', 'CompanyUserController::new', ['filter' => 'permission:settings:view']);
    $routes->post('company-users/create', 'CompanyUserController::create', ['filter' => 'permission:settings:manage']);
    $routes->get('company-users/(:num)/edit', 'CompanyUserController::edit/$1', ['filter' => 'permission:settings:manage']);
    $routes->post('company-users/(:num)/update', 'CompanyUserController::update/$1', ['filter' => 'permission:settings:manage']);
    $routes->post('company-users/(:num)/delete', 'CompanyUserController::delete/$1', ['filter' => 'permission:settings:manage']);
});


// --- Property CRUD Routes ---
$routes->group('properties', ['filter' => ['auth', 'permission:property-manage:view']], function($routes) {
    $routes->get('getproject/(:num)', 'PropertyController::getProject');
    $routes->get('getplots/(:num)/(:num)', 'PropertyController::getPlots/$1/$2'); // available plots of a size (plot projects)
    $routes->get('house-quote/(:num)', 'PropertyController::houseQuote/$1');       // House builder: price of the house being designed
    $routes->post('house-floorplan', 'PropertyController::houseFloorPlan');        // House builder: the buyer's own floor plan
    $routes->get('plotgrid/(:num)', 'PropertyController::getPlotGrid/$1');         // block-by-block layout popup (projects without a map)
    $routes->get('plotmap/(:num)', 'PropertyController::getPlotMap/$1');           // MAP step 2: buyer's layout-map picker
    $routes->get('purchase', 'PropertyController::purchaseProperty'); // Requires Properties:view
    $routes->get('listbyuser/(:num)', 'PropertyController::listByUser/$1'); // Requires Properties:view
    $routes->post('update/(:num)', 'PropertyController::update/$1', ['filter' => 'permission:property-manage:edit']);
    $routes->get('purchasehistory', 'PropertyController::purchaseHistory', ['filter' => 'permission:property-manage:view']);
    // Broker holds: keep a plot for 48 hours, see / release them (brokers only, checked in the controller)
    $routes->post('hold', 'PropertyController::holdPlot');
    $routes->post('hold/release', 'PropertyController::releaseHold');
    $routes->get('held', 'PropertyController::heldProperties');
    $routes->get('historystate', 'PropertyController::historyState', ['filter' => 'permission:property-manage:view']);
    $routes->get('refund-process/(:any)', 'PropertyController::refundProcess/$1', ['filter' => 'permission:property-manage:view']);
    $routes->get('refund-forms/(:any)', 'PropertyController::refundFormsPdf/$1', ['filter' => 'permission:property-manage:view']); // personalised cancellation pack PDF
    $routes->post('refund-request', 'PropertyController::refundRequest', ['filter' => 'permission:property-manage:view']);
    $routes->post('refund-document', 'PropertyController::uploadRefundDocument', ['filter' => 'permission:property-manage:view']); // upload signed docs later
    $routes->get('refund-document/view/(:num)', 'PropertyController::viewRefundDocument/$1', ['filter' => 'permission:property-manage:view']); // authenticated doc stream
    $routes->post('refund-cancel', 'PropertyController::cancelRefund', ['filter' => 'permission:property-manage:view']); // user cancels own pending refund
    $routes->get('userpurchasehistory/(:num)', 'PropertyController::userPurchaseHistory/$1', ['filter' => 'permission:property-manage:view']);
    $routes->match(['GET', 'POST'], 'registryprocess', 'PropertyController::registryProcess', ['filter' => 'permission:property-manage:view']);
    $routes->get('registryprocess/(:num)/(:num)', 'PropertyController::registryProcess/$1/$2', ['filter' => 'permission:property-manage:view']);
    $routes->get('agreementprocess', 'PropertyController::agreementProcess', ['filter' => 'permission:property-manage:view']);    
    $routes->get('soldlist', 'PropertyController::SoldPropertyList', ['filter' => 'permission:property-manage:view']);
    $routes->get('sale-commissions/(:any)', 'PropertyController::saleCommissions/$1', ['filter' => 'permission:property-manage:view']);
    $routes->post('execute-refund', 'PropertyController::executeRefund', ['filter' => 'permission:property-manage:view']);
    // Admin Refunds dashboard
    $routes->get('refunds', 'RefundController::index', ['filter' => 'permission:property-manage:view']);
    $routes->get('refunds/details/(:num)', 'RefundController::details/$1', ['filter' => 'permission:property-manage:view']);
    $routes->post('refunds/mark-paid', 'RefundController::markPaid', ['filter' => 'permission:property-manage:view']);
    $routes->post('refunds/reject', 'RefundController::reject', ['filter' => 'permission:property-manage:view']);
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

// ════════════════════════════════════════════════════════════════════════════
// MOBILE APP API (api/v1) — isolated, stateless Bearer-token surface.
//   • Own namespace (App\Controllers\Api), own guard (apiauth filter).
//   • CSRF-exempt via Config/Filters.php ('api/*' except) — token auth replaces CSRF.
//   • Reuses existing Models/Services; does NOT touch web/session routes.
// Defined before the catch-all (:any) route so GET endpoints aren't shadowed.
// ════════════════════════════════════════════════════════════════════════════
$routes->group('api/v1', ['namespace' => 'App\Controllers\Api', 'filter' => 'cors'], function($routes) {
    // CORS preflight passthrough for every endpoint in this group.
    $routes->options('(:any)', static function () {
        return service('response')->setStatusCode(200);
    });

    // ── Auth (public) ────────────────────────────────────────────────
    $routes->post('auth/login',    'AuthController::login');
    $routes->post('auth/register', 'AuthController::register');
    $routes->post('auth/refresh',  'AuthController::refresh');
    $routes->post('auth/resolve-referral', 'AuthController::resolveReferral');

    // ── Auth (Bearer token required) ─────────────────────────────────
    $routes->post('auth/logout', 'AuthController::logout', ['filter' => 'apiauth']);
    $routes->get ('auth/me',     'AuthController::me',     ['filter' => 'apiauth']);

    // ── User features (Bearer token required) ────────────────────────
    $routes->get ('dashboard',       'DashboardController::index', ['filter' => 'apiauth']);
    $routes->get ('profile',         'ProfileController::show',    ['filter' => 'apiauth']);
    $routes->post('profile',         'ProfileController::update',  ['filter' => 'apiauth']);
    $routes->put ('profile',         'ProfileController::update',  ['filter' => 'apiauth']);
    $routes->post('profile/upload',  'ProfileController::upload',  ['filter' => 'apiauth']);

    // ── Properties / projects / refunds ──────────────────────────────
    $routes->get ('projects',                 'PropertyController::projects',       ['filter' => 'apiauth']);
    $routes->get ('projects/(:num)',          'PropertyController::project/$1',     ['filter' => 'apiauth']);
    $routes->get ('purchases',                'PropertyController::purchases',      ['filter' => 'apiauth']);
    $routes->get ('refund/estimate/(:any)',   'PropertyController::refundEstimate/$1', ['filter' => 'apiauth']);
    $routes->post('refund/request',           'PropertyController::refundRequest',  ['filter' => 'apiauth']);

    // ── Payments (read + TDS submit) ─────────────────────────────────
    // Upcoming payment slots. The member's own (Bearer), and the company-wide
    // feed for reminder campaigns (X-API-KEY, server-to-server). Both read
    // the same UpcomingPaymentService, so they can never disagree.
    $routes->get ('payments/upcoming',        'PaymentController::upcoming',        ['filter' => 'apiauth']);
    $routes->get ('payments/upcoming/all',    'PaymentController::upcomingAll',     ['filter' => 'api_guard']);
    $routes->get ('payments/pending',         'PaymentController::pending',         ['filter' => 'apiauth']);
    $routes->get ('payments/pending/(:any)',  'PaymentController::pendingBySale/$1',['filter' => 'apiauth']);
    $routes->get ('payments/sale/(:any)',     'PaymentController::salePayments/$1', ['filter' => 'apiauth']);
    $routes->post('payments/tds-submit',      'PaymentController::tdsSubmit',       ['filter' => 'apiauth']);
    $routes->post('payments/roi/validate',    'PaymentController::roiValidate',     ['filter' => 'apiauth']);
    $routes->post('payments/coupon/validate', 'PaymentController::couponValidate',  ['filter' => 'apiauth']);
    // Razorpay top-up checkout (instalment payments against an existing sale)
    $routes->post('payments/gateway/topup/order',      'PaymentController::topupOrder',     ['filter' => 'apiauth']);
    $routes->post('payments/gateway/topup/confirm',    'PaymentController::topupConfirm',   ['filter' => 'apiauth']);
    // Razorpay initial-purchase checkout (new units / broker registration)
    $routes->post('payments/gateway/purchase/order',   'PaymentController::purchaseOrder',  ['filter' => 'apiauth']);
    $routes->post('payments/gateway/purchase/confirm', 'PaymentController::purchaseConfirm',['filter' => 'apiauth']);
    $routes->post('payments/purchase/manual',          'PaymentController::purchaseManual', ['filter' => 'apiauth']);

    // ── Withdrawals + bank accounts ──────────────────────────────────
    $routes->get ('withdrawals/summary',      'WithdrawalController::summary',      ['filter' => ['apiauth', 'network']]);
    $routes->get ('withdrawals/banks',        'WithdrawalController::banks',        ['filter' => 'apiauth']);
    $routes->post('withdrawals/banks/default','WithdrawalController::setDefaultBank',['filter' => 'apiauth']);
    $routes->post('withdrawals/banks',        'WithdrawalController::addBank',      ['filter' => 'apiauth']);
    $routes->post('withdrawals/request',      'WithdrawalController::request',      ['filter' => ['apiauth', 'network']]);
    $routes->get ('withdrawals',              'WithdrawalController::index',        ['filter' => ['apiauth', 'network']]);

    // ── Team / network ───────────────────────────────────────────────
    $routes->get ('team/direct',              'TeamController::direct',             ['filter' => ['apiauth', 'network']]);
    $routes->get ('team/unpaid',              'TeamController::unpaid',             ['filter' => ['apiauth', 'network']]);
    $routes->get ('team/downline',            'TeamController::downline',           ['filter' => ['apiauth', 'network']]);
    $routes->get ('team/tree',                'TeamController::tree',               ['filter' => ['apiauth', 'network']]);

    // ── Notifications + device tokens ────────────────────────────────
    $routes->get   ('notifications',                 'NotificationController::feed',         ['filter' => 'apiauth']);
    $routes->get   ('notifications/unread-count',    'NotificationController::unreadCount',  ['filter' => 'apiauth']);
    $routes->post  ('notifications/mark-read/(:num)','NotificationController::markRead/$1',  ['filter' => 'apiauth']);
    $routes->post  ('notifications/mark-all-read',   'NotificationController::markAllRead',  ['filter' => 'apiauth']);
    $routes->delete('notifications/(:num)',          'NotificationController::destroy/$1',  ['filter' => 'apiauth']);
    $routes->post  ('device-token',                  'NotificationController::registerDevice',['filter' => 'apiauth']);
    $routes->delete('device-token',                  'NotificationController::deleteDevice', ['filter' => 'apiauth']);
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
    // The slot dialog's project dropdown: which slots apply to a date for a
    // given project (its own, or inherited from the shared calendar).
    $routes->get('slots-for', 'RegistryController::slotsFor',
        ['as' => 'RegistryController::slotsFor']);
    $routes->post('approveBooking', 'RegistryController::approveBooking');
    $routes->get('approvedbookings', 'RegistryController::approvedBookings');
    $routes->get('processedbookings', 'RegistryController::processedBookings');
    $routes->get('cancelledbookings', 'RegistryController::cancelledBookings');
    $routes->get('missedbookings', 'RegistryController::missedBookings');
    $routes->get('registrydoc', 'RegistryController::registryDoc', ['filter' => 'auth']); // Admin-only (checked in controller); hidden from sidebar
    $routes->post('rescheduleBooking', 'RegistryController::rescheduleBooking');
    $routes->get('markMissedBookings', 'RegistryController::markMissedBookings');
    $routes->post('updatestatus', 'RegistryController::updateStatus'); // Admin-only (checked in controller): advance a booking's fulfilment stage
});

// --- Income Adjustment: apply available income to a pending unit payment ---
// Auth-gated for all; admin-only actions re-check the role inside the controller
// (the permission filter is disabled app-wide).
$routes->group('income-adjust', ['filter' => 'auth'], function($routes) {
    $routes->get('available/(:any)', 'PaymentController::incomeAdjustAvailable/$1'); // user: modal data for a sale
    $routes->get('status',            'PaymentController::incomeAdjustStatus');      // user: is Pay with Income enabled (live poll)
    $routes->post('request',          'PaymentController::incomeAdjustRequest');     // user: raise a request
    $routes->get('requests',          'PaymentController::incomeAdjustRequests');    // admin: console
    $routes->post('approve',          'PaymentController::incomeAdjustApprove');     // admin
    $routes->post('reject',           'PaymentController::incomeAdjustReject');      // admin
    $routes->post('admin-create',     'PaymentController::incomeAdjustAdminCreate'); // admin: create + approve
    $routes->get('user-data/(:num)',  'PaymentController::incomeAdjustUserData/$1'); // admin: modal data for a user
});

// --- Company Teams: a company broker manages team members (agents) ---
// Auth-gated; the controller enforces owner (company) vs agent scope.
$routes->get ('company-team',                'CompanyTeamController::myTeam',      ['filter' => 'auth']);
$routes->post('company-team/add',            'CompanyTeamController::addMember',   ['filter' => 'auth']);
$routes->post('company-team/toggle',         'CompanyTeamController::toggleMember',['filter' => 'auth']);
$routes->get ('company-team/my-referrals',   'CompanyTeamController::myReferrals', ['filter' => 'auth']);

// Razorpay's server calls this: no login or CSRF token exists, the X-Razorpay-Signature check is the guard.
$routes->post('payments/gateway-webhook', 'PaymentController::gatewayWebhook');

// --- Payments CRUD Routes ---
$routes->group('payments', ['filter' => ['auth', 'permission:payment-manage:view']], function($routes) {
    $routes->get('(:num)', 'PaymentController::index/$1'); // List payments for a specific sale
    $routes->get('create/(:num)', 'PaymentController::create/$1', ['filter' => 'permission:payment-manage:create']); // Add a payment for a specific sale
    $routes->post('store', 'PaymentController::store', ['filter' => 'permission:payment-manage:create']);
    $routes->post('createpayment', 'PaymentController::createPayment', ['filter' => 'permission:payment-manage:create']); 
    $routes->post('applydisc', 'PaymentController::applyDiscount', ['filter' => 'permission:payment-manage:create']); 
    $routes->get('delete/(:num)', 'PaymentController::delete/$1', ['filter' => 'permission:payment-manage:delete']);
    $routes->get('acknowledge', 'PaymentController::acknowlegdeSale', ['filter' => 'permission:payment-manage:view']);
    $routes->get('my', 'PaymentController::memberPayments', ['filter' => 'permission:payment-manage:view']);
    $routes->get('getdetails/(:num)', 'PaymentController::getDetails/$1', ['filter' => 'permission:payment-manage:view']);
    $routes->match(['GET', 'POST'], 'paynow', 'PaymentController::payNow', ['filter' => 'permission:payment-manage:view']);
    // Pay Now flow (top-up payments against an existing sale_id with pending balance)
    $routes->get ('pay-now/(:any)',     'PaymentController::payNow/$1',     ['filter' => 'permission:payment-manage:view']);
    $routes->post('topup-initiate',     'PaymentController::topupGatewayDisabled', ['filter' => 'permission:payment-manage:view']);
    $routes->post('topup-callback',     'PaymentController::topupCallback', ['filter' => 'permission:payment-manage:view']);
    $routes->post('topup-manual',       'PaymentController::topupManual',   ['filter' => 'permission:payment-manage:view']);
    // Late-payment penalties. Viewing is open to accounts staff; waiving is
    // gated to a full admin inside the controller — writing off money owed is
    // not an accounts-clerk action.
    // Upcoming payments — every open sale's next slot, most urgent first,
    // with a one-click reminder. Same UpcomingPaymentService as the API and
    // the daily cron, so all three agree on who owes what by when.
    $routes->get ('upcoming',                   'PaymentController::upcomingList',   ['filter' => 'permission:payment-manage:view']);
    $routes->post('upcoming/remind',            'PaymentController::upcomingRemind', ['filter' => 'permission:payment-manage:view']);
    $routes->get ('penalties',                  'PaymentController::penaltiesList', ['filter' => 'permission:payment-manage:view']);
    $routes->get ('penalties/ledger/(:segment)','PaymentController::penaltyLedger/$1', ['filter' => 'permission:payment-manage:view']);
    $routes->post('penalties/waive',            'PaymentController::penaltyWaive',  ['filter' => 'permission:payment-manage:view']);
    
    $routes->get('getpaydetails/(:any)', 'PaymentController::getPaymentDetails/$1', ['filter' => 'permission:payment-manage:view']);
    $routes->get('verifycreditnote/(:num)', 'PaymentController::verifyCreditNote/$1', ['filter' => 'permission:payment-manage:view']); // Stage A/B: check the credit note a payment used
    $routes->get('received', 'PaymentController::paymentReceived', ['filter' => 'permission:payment-manage:view']);
    // Stage B queue — payments details-verified (AVerified) awaiting bank-receipt confirmation.
    $routes->get('bankconfirm', 'PaymentController::paymentBankConfirm', ['filter' => 'permission:payment-manage:view']);
    $routes->get('receivedhistory', 'PaymentController::paymentReceivedHistory', ['filter' => 'permission:payment-manage:view']);
    $routes->get('salesledger', 'PaymentController::salesLedger', ['filter' => 'permission:payment-manage:view']);
    $routes->post('reverseSale/(:segment)', 'PaymentController::reverseSale/$1', ['filter' => 'permission:payment-manage:delete']);
    $routes->get('rejecthistory', 'PaymentController::paymentRejectHistory', ['filter' => 'permission:payment-manage:view']);
    $routes->post('reopen-for-review', 'PaymentController::reopenPaymentForReview', ['filter' => 'permission:payment-manage:create']);
    $routes->get('sent', 'PaymentController::paymentSent', ['filter' => 'permission:payment-manage:view']);
    $routes->get('senthistory', 'PaymentController::paymentSentHistory', ['filter' => 'permission:payment-manage:view']);
    $routes->get('approve', 'PaymentController::approvePayment', ['filter' => 'permission:payment-manage:view']);
    $routes->get('history', 'PaymentController::paymentHistory', ['filter' => 'permission:payment-manage:view']);
    // Stage A — verify payment details only (New -> AVerified). No money/units move.
    $routes->post('markdetailsverified', 'PaymentController::markDetailsVerified', ['filter' => 'permission:payment-manage:create']);
    // Stage B — bank receipt confirmation + FINAL approval (AVerified -> Approved/Part).
    $routes->post('markverified', 'PaymentController::markVerifiedPayment', ['filter' => 'permission:payment-manage:create']);
    $routes->post('markpartpayment', 'PaymentController::markPartsPayment', ['filter' => 'permission:payment-manage:create']);
    $routes->post('markbogus', 'PaymentController::markBogussPayment', ['filter' => 'permission:payment-manage:create']);
    // Correct the amount actually received, before approval. Gated in the
    // controller to Accounts (B) / Admin — the stage that confirms the bank.
    $routes->post('correctamount', 'PaymentController::correctReceivedAmount', ['filter' => 'permission:payment-manage:create']);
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
    $routes->get ('gateway-pending',        'PaymentController::gatewayPendingList');
    $routes->post('gateway-reconcile',      'PaymentController::gatewayReconcile');
    $routes->post('gateway-mark-abandoned', 'PaymentController::gatewayMarkAbandoned');
    // User-dismissed-modal → mark their own pending row Abandoned (session-auth, in controller)
    $routes->post('gateway-abandon',        'PaymentController::gatewayAbandon');
    // Fresh CSRF token for a page that has lost sync with the server's rotated
    // hash. GET, so fetching it never rotates the token it is reporting.
    $routes->get ('csrf-token',             'PaymentController::csrfToken');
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
$routes->group('team', ['filter' => ['auth', 'network', 'permission:team-manage:view']], function($routes) {
    $routes->get('direct', 'TeamController::index'); 
    $routes->post('make-sub-broker', 'TeamController::makeSubBroker'); // broker (with the admin's permission) promotes a direct investor
    $routes->get('leaderboard', 'TeamController::myLeaderBoard', ['filter' => 'permission:team-manage:view']);
    $routes->get('unpaid', 'TeamController::myUnPaid', ['filter' => 'permission:team-manage:view']);
    // Add this in app/Config/Routes.php
    // $routes->get('api/network/tree/(:segment)', 'NetworkController::getTree/$1', ['filter' => ['auth', 'permission:team-manage:view']]);
    $routes->get('teamtree', 'TeamController::viewTree', ['filter' => ['auth', 'permission:team-manage:view']]);
    $routes->get('usertreview/(:segment)', 'TeamController::userTreeView/$1', ['filter' => ['auth', 'permission:team-manage:view']]);

});

// --- Income CRUD Routes ---
$routes->group('income', ['filter' => ['auth', 'network', 'permission:income-manage:view']], function($routes) {
    $routes->get('directincome', 'IncomeController::directIncome'); 
    $routes->get('passupincome', 'IncomeController::passUpIncome', ['filter' => 'permission:income-manage:view']);
    $routes->get('rankupgrade', 'IncomeController::rankIncome', ['filter' => 'permission:income-manage:view']);
    // $routes->get('lifetimeincome', 'IncomeController::lifetimeIncome', ['filter' => 'permission:income-manage:view']); // DISABLED — Royalty (Lifetime) Income hidden & disabled
     $routes->get('admindirectincome', 'IncomeController::adminDirectIncome'); 
    $routes->get('adminpassupincome', 'IncomeController::adminPassUpIncome', ['filter' => 'permission:income-manage:view']);
    $routes->get('adminrankincome', 'IncomeController::adminRankIncome', ['filter' => 'permission:income-manage:view']);
    // $routes->get('adminlti', 'IncomeController::adminLifetimeIncome', ['filter' => 'permission:income-manage:view']); // DISABLED — Royalty (Lifetime) Income hidden & disabled
    // $routes->get('genlti', 'IncomeController::generateLTI', ['filter' => 'permission:income-manage:view']); // DISABLED — lifetime income generation stopped (method was already a broken no-op)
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
$routes->group('coupons', ['filter' => ['auth', 'permission:coupon-manage:view']], function($routes) {
    $routes->get('/', 'CouponController::index');
    $routes->get('new', 'CouponController::create', ['filter' => 'permission:coupon-manage:view']);    // Create Form (CREATE)
    $routes->post('store', 'CouponController::store', ['filter' => 'permission:coupon-manage:create']);  // Store (CREATE)
    $routes->get('edit/(:num)', 'CouponController::edit/$1', ['filter' => 'permission:coupon-manage:edit']);    // Edit Form (UPDATE)
    $routes->post('update/(:num)', 'CouponController::update/$1', ['filter' => 'permission:coupon-manage:update']); // Update (UPDATE)
    $routes->get('get_last_code', 'CouponController::get_last_code', ['filter' => 'permission:coupon-manage:view']); // Update (UPDATE)
    $routes->post('generate', 'CouponController::generate', ['filter' => 'permission:coupon-manage:create']); // Update (UPDATE)
    $routes->get('search-user', 'CouponController::searchUser');
    $routes->get('search-broker', 'CouponController::searchBroker');
    // Bulk broker credit notes (separate, parallel flow)
    $routes->get('bulk', 'CouponController::bulkCreate', ['filter' => 'permission:coupon-manage:create']);   // Bulk Form
    $routes->post('bulkstore', 'CouponController::bulkStore', ['filter' => 'permission:coupon-manage:create']); // Bulk Store
});

// User-issued Credit Notes — a VERIFIED user (admin must enable the
// can_create_creditnote flag) issues single notes to their own team members,
// capped at their pure withdrawal balance. Gated by the auth filter only; the
// per-user capability + verified checks are enforced inside the controller.
$routes->group('usercreditnotes', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'UserCreditNoteController::index');                 // List of notes this user has issued
    $routes->get('new', 'UserCreditNoteController::create');              // Create form
    $routes->post('store', 'UserCreditNoteController::store');            // Store a new note
    $routes->get('search-team', 'UserCreditNoteController::searchTeam');  // AJAX: search own team members
});

// Broker-assigned Credit Notes — a broker views the bulk batch(es) issued TO
// them (assigned_broker_id = self) with usage, and downloads the list. Self-
// scoped inside the controller; the auth filter is all that's needed.
$routes->group('brokercreditnotes', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'BrokerCreditNoteController::index');               // List of notes issued to this broker
    $routes->get('download/csv', 'BrokerCreditNoteController::downloadCsv');
    $routes->get('download/pdf', 'BrokerCreditNoteController::downloadPdf');
});

// Online KYC (self-service) — Aadhaar OTP eKYC + PAN for the logged-in user.
// Bank verification fires automatically when a bank account is added.
$routes->group('kyc', ['filter' => 'auth'], function($routes) {
    $routes->post('pan',            'KycController::pan');
    $routes->post('aadhaar/init',   'KycController::aadhaarInit');
    $routes->post('aadhaar/verify', 'KycController::aadhaarVerify');
    $routes->post('gst',            'KycController::gst');            // company entity (self)
    $routes->get('status',          'KycController::status');
    // Add-on user KYC (Aadhaar OTP + PAN), run by the add-on's owner or an admin.
    $routes->post('addon/pan',            'KycController::addonPan');
    $routes->post('addon/aadhaar/init',   'KycController::addonAadhaarInit');
    $routes->post('addon/aadhaar/verify', 'KycController::addonAadhaarVerify');
    // Admin-assisted KYC for a target user (from the viewuser page).
    $routes->post('admin/pan',            'KycController::adminPan',            ['filter' => 'permission:users:edit']);
    $routes->post('admin/aadhaar/init',   'KycController::adminAadhaarInit',    ['filter' => 'permission:users:edit']);
    $routes->post('admin/aadhaar/verify', 'KycController::adminAadhaarVerify',  ['filter' => 'permission:users:edit']);
    $routes->post('admin/bank',           'KycController::adminBank',           ['filter' => 'permission:users:edit']);
    $routes->post('admin/gst',            'KycController::adminGst',            ['filter' => 'permission:users:edit']);
});

// Broker-delegated Rank Upgrades — a user granted can_upgrade_rank promotes
// members in their OWN downline, upward and capped at one rank below their own.
// Capability + downline + cap checks are enforced inside the controller.
$routes->group('brokerrank', ['filter' => ['auth', 'network']], function($routes) {
    $routes->get('/', 'BrokerRankController::index');            // Downline members + allowed target ranks
    $routes->post('upgrade', 'BrokerRankController::upgrade');   // Perform an upgrade
});

//Withdrawal Routs
$routes->group('withdrawals', ['filter' => ['auth', 'network', 'permission:withdrawal:view']], function($routes) {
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
    $routes->get('rejected', 'WithdrawalController::rejectedWithdrawal');
    $routes->get('history', 'WithdrawalController::history'); // member's own all-status ledger (invoice + receipt)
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
// The current CSRF token, for a long-open form whose token another tab's save has replaced (tokens are single-use).
$routes->get('csrf-token', static fn () => service('response')->setJSON(['name' => csrf_token(), 'hash' => csrf_hash()]), ['filter' => 'auth']);

$routes->group('projects', ['filter' => ['auth', 'permission:project-manage:view']], function($routes) {
    // 1. List View
    $routes->get('list', 'ProjectController::list');
    $routes->get('value/(:num)', 'ProjectController::value/$1');   // AJAX: live project value (Total project value popup)

    // 2. Create View (Shows the empty form)
    $routes->get('create', 'ProjectController::index', ['filter' => 'permission:project-manage:create']);

    // 3. Store/Update Logic (POST)
    $routes->post('store', 'ProjectController::create', ['filter' => 'permission:project-manage:create']);
    $routes->post('store/(:num)', 'ProjectController::create/$1', ['filter' => 'permission:project-manage:edit']);

    // 4. Show Details (Main display with dynamic pricing calculation)
    $routes->get('show/(:num)', 'ProjectController::getPropertyCost/$1', ['filter' => 'permission:project-manage:view']);

    // 5. Update View (GET - Shows the form with existing data)
    $routes->get('update/(:num)', 'ProjectController::update/$1', ['filter' => 'permission:project-manage:edit']);
    
    // Note: The POST for update now points to 'store/ID' in the form action, 
    // so we don't strictly need a separate POST update route unless you prefer it.

    // 6. JSON API for Project Details
    $routes->get('getproject/(:num)', 'ProjectController::getProjectDetails/$1', ['filter' => 'permission:project-manage:view']);
    
    // 7. Delete a project nobody has bought into (POST: it removes the project and everything under it)
    $routes->post('delete/(:num)', 'ProjectController::delete/$1', ['filter' => 'permission:project-manage:delete']);
    // 8. Lifecycle status — only an Active project accepts new purchases
    $routes->post('setstatus', 'ProjectController::setStatus', ['filter' => 'permission:project-manage:edit']);
});

// PLOT-4 — Plot inventory for plot-type projects (reuses the project-manage module).
$routes->group('projectplots', ['filter' => ['auth', 'permission:project-manage:view']], function($routes) {
    // 1. Overview of every plot project, then one project's inventory
    //    (filters: project_id, status, block, size, q)
    $routes->get('/', 'ProjectPlotController::index');
    $routes->get('inventory', 'ProjectPlotController::inventory');
    // 2. Single plot create / edit — one POST handles insert and update
    $routes->get('create', 'ProjectPlotController::create', ['filter' => 'permission:project-manage:create']);
    $routes->get('edit/(:num)', 'ProjectPlotController::edit/$1', ['filter' => 'permission:project-manage:edit']);
    // Both forms are declared: `store` (insert) and `store/{id}` (update). An
    // optional `(:num)?` alone does not match the bare URI — the `/` is literal.
    $routes->post('store', 'ProjectPlotController::store', ['filter' => 'permission:project-manage:create']);
    $routes->post('store/(:num)', 'ProjectPlotController::store/$1', ['filter' => 'permission:project-manage:edit']);
    $routes->get('delete/(:num)', 'ProjectPlotController::delete/$1', ['filter' => 'permission:project-manage:edit']);
    // 3. Bulk generate a numbered run of plots
    $routes->get('bulk', 'ProjectPlotController::bulk', ['filter' => 'permission:project-manage:create']);
    $routes->post('generate', 'ProjectPlotController::generate', ['filter' => 'permission:project-manage:create']);
    $routes->post('assignkhasra', 'ProjectPlotController::assignKhasra', ['filter' => 'permission:project-manage:edit']);
    // 4. CSV import / template / export
    $routes->post('import', 'ProjectPlotController::import', ['filter' => 'permission:project-manage:create']);
    $routes->get('template', 'ProjectPlotController::template', ['filter' => 'permission:project-manage:view']);
    $routes->post('readsheet', 'ProjectPlotController::readSheet'); // plot sheet -> rows to check on the project form
    $routes->get('export', 'ProjectPlotController::export', ['filter' => 'permission:project-manage:view']);
    // 5. Interactive layout map (base linework served separately + cached)
    $routes->get('map', 'ProjectPlotController::map');
    $routes->get('basemap/(:num)', 'ProjectPlotController::basemap/$1');
    // 5a. Release phases — only plots in an OPEN phase can be bought
    $routes->get('phases', 'ProjectPlotController::phases');
    $routes->post('phasecreate', 'ProjectPlotController::phaseCreate', ['filter' => 'permission:project-manage:edit']);
    $routes->post('phaseassign', 'ProjectPlotController::phaseAssign', ['filter' => 'permission:project-manage:edit']);
    $routes->get('phasetoggle/(:num)', 'ProjectPlotController::phaseToggle/$1', ['filter' => 'permission:project-manage:edit']);
    $routes->get('phasedelete/(:num)', 'ProjectPlotController::phaseDelete/$1', ['filter' => 'permission:project-manage:edit']);
    // 5b. Map & schedule management — import traced geometry / official areas
    $routes->get('mapmanage', 'ProjectPlotController::mapManage', ['filter' => 'permission:project-manage:edit']);
    $routes->post('mapimport', 'ProjectPlotController::mapImport', ['filter' => 'permission:project-manage:edit']);
    $routes->post('scheduleimport', 'ProjectPlotController::scheduleImport', ['filter' => 'permission:project-manage:edit']);
    $routes->get('scheduletemplate', 'ProjectPlotController::scheduleTemplate');
    // Stand-in areas for testing before the official schedule exists (reversible)
    $routes->get('usetestareas', 'ProjectPlotController::useTestAreas', ['filter' => 'permission:project-manage:edit']);
    $routes->get('reverttestareas', 'ProjectPlotController::revertTestAreas', ['filter' => 'permission:project-manage:edit']);
    $routes->get('mapremove', 'ProjectPlotController::mapRemove', ['filter' => 'permission:project-manage:edit']);
    // 6. Holds — free one abandoned hold, or sweep all expired ones
    $routes->get('release/(:num)', 'ProjectPlotController::release/$1', ['filter' => 'permission:project-manage:edit']);
    $routes->get('reclaim', 'ProjectPlotController::reclaim', ['filter' => 'permission:project-manage:edit']);
});

// User Bank Account Management (requires specific permissions for 'userbank' module)
$routes->group('userbank', ['filter' => ['auth', 'permission:userbank:view']], function($routes) {
    $routes->get('/', 'UserBankController::index'); // Requires userbank:view
    $routes->get('statuses', 'UserBankController::statuses');
    $routes->get('create', 'UserBankController::create', ['filter' => 'permission:userbank:create']); // Requires userbank:create
    $routes->post('store', 'UserBankController::store', ['filter' => 'permission:userbank:create']); // Requires userbank:create
    $routes->get('edit/(:num)', 'UserBankController::edit/$1', ['filter' => 'permission:userbank:edit']); // Requires userbank:edit
    $routes->put('update/(:num)', 'UserBankController::update/$1', ['filter' => 'permission:userbank:edit']); // Requires userbank:edit
    $routes->put('updbankdefault/(:num)', 'UserBankController::updbankdefault/$1', ['filter' => 'permission:userbank:edit']); // Requires userbank:edit
    // Members may disable only their own account; only an Admin can restore it.
    $routes->put('disable/(:num)', 'UserBankController::disable/$1');
    $routes->put('enable/(:num)', 'UserBankController::enable/$1');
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
    $routes->post('companysettings/updateaddress', 'CompanySettingController::updateAddress');
    $routes->get('companysettings/deleteaddress/(:num)', 'CompanySettingController::deleteAddress/$1');
    $routes->post('companysettings/refundform', 'CompanySettingController::updateRefundForm');
    $routes->post('companysettings/addbank', 'CompanySettingController::addBankAccount');
    $routes->post('companysettings/updatebank', 'CompanySettingController::updateBank');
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
// ── Member lists: named, reusable sets of members ────────────────────────────
// A list grants nothing by itself — it is a saved selection. Applying one (to
// project access, and later to email or offers) writes ordinary per-member rows.
$routes->group('userlists', ['filter' => 'permission:user-lists:view'], static function ($routes) {
    $routes->get ('/',                  'UserListController::index');
    $routes->post('create',             'UserListController::store');
    $routes->get ('search/(:num)',      'UserListController::search/$1');
    $routes->get ('(:num)',             'UserListController::manage/$1');
    $routes->post('(:num)/update',      'UserListController::update/$1');
    $routes->post('(:num)/delete',      'UserListController::destroy/$1');
    $routes->post('(:num)/archive',     'UserListController::archive/$1');
    $routes->post('members/add',        'UserListController::addMembers');
    $routes->post('members/remove',     'UserListController::removeMember');
});

// ── Project access: which members may see and buy which project ──────────────
// Gated on the `project-access` module, held by Admin and Company. Deliberately
// NOT `project-manage` — admitting members is a different job from editing a
// project's price or khasra details.
$routes->group('projects', ['filter' => 'permission:project-access:view'], static function ($routes) {
    $routes->get ('access',              'ProjectAccessController::index');
    $routes->get ('access/(:num)',       'ProjectAccessController::manage/$1');
    $routes->get ('access/search/(:num)','ProjectAccessController::search/$1');
    $routes->post('access/mode',         'ProjectAccessController::setMode');
    $routes->post('access/grant',        'ProjectAccessController::grant');
    $routes->post('access/revoke',       'ProjectAccessController::revoke');
    $routes->post('access/grant-list',   'ProjectAccessController::grantFromList');
});

// Admin-initiated password reset: generates a password, emails it to the member,
// and never shows it to anyone — including the admin who triggered it.
$routes->post('users/send-new-password', 'UserController::sendNewPassword');

$routes->get('(:any)', 'ProfileController::redirect/$1');
