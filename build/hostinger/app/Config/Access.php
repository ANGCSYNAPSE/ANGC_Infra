<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Who may call which controller action. App\Filters\AccessFilter enforces it on
 * every web request, whatever the route's own filters say.
 *
 * Key:  'Controller' (default for all its actions) or 'Controller::method'.
 * Rule: comma-separated list; the request passes if ANY item matches.
 *   ''              admin only
 *   public          no login needed
 *   member          any logged-in account
 *   staff           any staff account
 *   accounts_a, accounts_b, verifier, withdrawal, registry, company
 *   owner:<check>   the record named in the request belongs to the caller
 * Admin passes every rule. A controller not listed here is left to its own checks.
 * In a controller that has a default, a new action is admin-only until listed.
 */
class Access extends BaseConfig
{
    public array $rules = [
        // ── Admin-only areas ────────────────────────────────────────────────
        'ActivityLog'  => '',
        'Admin'        => '',
        'PrivateFiles' => '',
        'Banner'       => '',
        'CompanySetting' => '',
        'CompanyUser'  => '',
        'Coupon'       => '',

        'Enquiry'      => '',
        'PaymentPlan'  => '',
        'Permission'   => '',
        'Project'      => '',
        'ProjectPlot'  => '',
        'ProjectRank'  => '',
        'Rank'         => '',
        'Refund'       => '',
        'Role'         => '',

        'Setting'      => '',
        'UserRanks'    => '',

        'ProjectAccess' => 'company',
        'UserList'      => 'company',

        // ── Payments ────────────────────────────────────────────────────────
        'Payment' => '',
        'Payment::gatewayWebhook'     => 'public',
        'Payment::cronAbandonStale'   => 'public',
        'Payment::csrfToken'          => 'member',
        'Payment::acknowlegdeSale'    => 'member',
        'Payment::createPayment'      => 'member',
        'Payment::initiateGatewayPayment' => 'member',
        'Payment::gatewayCallback'    => 'member',
        'Payment::gatewayAbandon'     => 'member',
        'Payment::applyDiscount'      => 'member',
        'Payment::applyRoi'           => 'member',
        'Payment::paymentHistory'     => 'member',
        'Payment::memberPayments'     => 'member',
        'Payment::payNow'             => 'member',
        'Payment::topupManual'        => 'member',
        'Payment::topupCallback'      => 'member',
        'Payment::topupGatewayDisabled' => 'member',
        'Payment::reupload'           => 'member',
        'Payment::processReupload'    => 'member',
        'Payment::saveTdsChallan'     => 'member',
        'Payment::incomeAdjustAvailable' => 'member',
        'Payment::incomeAdjustStatus'    => 'member',
        'Payment::incomeAdjustRequest'   => 'member',
        'Payment::getPaymentDetails'  => 'owner:payment,accounts_a,accounts_b',
        'Payment::getTdsDetails'      => 'owner:payment,accounts_a,accounts_b',
        'Payment::paymentReceived'     => 'accounts_a',
        'Payment::markDetailsVerified' => 'accounts_a',
        'Payment::paymentBankConfirm'  => 'accounts_b',
        'Payment::markVerifiedPayment' => 'accounts_b',
        'Payment::markBogussPayment'   => 'accounts_a,accounts_b',
        'Payment::markPartsPayment'    => 'accounts_a,accounts_b',
        'Payment::correctReceivedAmount' => 'accounts_a,accounts_b',
        'Payment::sendRejectionReminder' => 'accounts_a,accounts_b',
        'Payment::paymentReceivedHistory' => 'accounts_a,accounts_b',
        'Payment::paymentRejectHistory'   => 'accounts_a,accounts_b',
        'Payment::upcomingList'       => 'accounts_a,accounts_b',
        'Payment::upcomingRemind'     => 'accounts_a,accounts_b',
        'Payment::verifyCreditNote'   => 'accounts_a,accounts_b',
        'Payment::penaltiesList'      => 'accounts_a,accounts_b',
        'Payment::penaltyLedger'      => 'accounts_a,accounts_b',
        'Payment::getIncomes'         => 'accounts_a,accounts_b',
        'Payment::markTdsPaid'        => 'accounts_a,accounts_b',
        'Payment::verifyTds'          => 'accounts_a,accounts_b',
        'Payment::gatewayPendingList'    => 'accounts_a,accounts_b',
        'Payment::gatewayReconcile'      => 'accounts_a,accounts_b',
        'Payment::gatewayMarkAbandoned'  => 'accounts_a,accounts_b',
        'Payment::gatewayDiag'           => 'accounts_a,accounts_b',

        // ── Users and profiles ──────────────────────────────────────────────
        'User' => '',
        'User::getUser'            => 'member',   // controller limits to self or admin
        'User::updateUser'         => 'member',   // controller limits to self or admin
        'User::list'               => 'verifier',
        'User::plist'              => 'verifier',
        'User::vlist'              => 'verifier',
        'User::rlist'              => 'verifier',
        'User::getRecords'         => 'verifier',
        'User::getVRecords'        => 'verifier',
        'User::getPenRecords'      => 'verifier',
        'User::getRejRecords'      => 'verifier',
        'User::rejectUser'         => 'verifier',
        'User::sendProfileReminder' => 'verifier',
        'User::checkUnique'        => 'verifier',
        'User::reraAgents'         => 'verifier',
        'User::setPartialPayment'  => 'owner:partialpay',

        'Profile' => '',
        'Profile::redirect'        => 'public',   // referral short links
        'Profile::redirectTyped'   => 'public',
        'Profile::index'           => 'member',
        'Profile::update'          => 'member',
        'Profile::saveReraNumber'  => 'member',
        'Profile::userSubmitVerify' => 'member',
        'Profile::aadharfupload'   => 'member',
        'Profile::aadharbupload'   => 'member',
        'Profile::panupload'       => 'member',
        'Profile::picupload'       => 'member',
        'Profile::saveGst'         => 'member',
        'Profile::removeGst'       => 'member',
        'Profile::checkCustomShortUrlName' => 'member',
        'Profile::createCustomShortUrl'    => 'member',
        'Profile::viewuser'        => 'owner:downline,staff',
        'Profile::verify'          => 'verifier',
        'Profile::userVerified'    => 'verifier',
        'Profile::userRejected'    => 'verifier',

        'AddonUser' => 'verifier',
        'AddonUser::store'         => 'owner:addonpost,verifier',
        'AddonUser::view'          => 'owner:addon,verifier',
        'AddonUser::forUser'       => 'owner:user,verifier',

        'Kyc::adminManualIdentity' => '',        // approving KYC by hand: admin only
        'Kyc::adminManualBank'     => '',
        'Kyc::adminPan'            => 'verifier,accounts_a,accounts_b',
        'Kyc::adminAadhaarInit'    => 'verifier,accounts_a,accounts_b',
        'Kyc::adminAadhaarVerify'  => 'verifier,accounts_a,accounts_b',
        'Kyc::adminBank'           => 'verifier,accounts_a,accounts_b',
        'Kyc::adminGst'            => 'verifier,accounts_a,accounts_b',

        // ── Property and registry ───────────────────────────────────────────
        'Property' => '',
        'Property::purchaseProperty' => 'member',
        'Property::getProject'       => 'member',
        'Property::getPlots'         => 'member',
        'Property::houseQuote'       => 'member',
        'Property::houseFloorPlan'   => 'member',
        'Property::getPlotGrid'      => 'member',
        'Property::getPlotMap'       => 'member',
        'Property::purchaseHistory'  => 'member',
        'Property::historyState'     => 'member',
        'Property::heldProperties'   => 'member',
        'Property::brokerInventory'  => 'member',   // controller lets brokers only
        'Property::holdPlot'         => 'member',
        'Property::releaseHold'      => 'member',
        'Property::refundProcess'    => 'member',
        'Property::refundFormsPdf'   => 'member',
        'Property::refundRequest'    => 'member',
        'Property::uploadRefundDocument' => 'member',
        'Property::cancelRefund'     => 'member',
        'Property::viewRefundDocument' => 'member',   // controller limits to owner or staff
        'Property::registryProcess'  => 'member',
        'Property::userPurchaseHistory' => 'owner:user,staff',

        'Registry' => 'registry',
        'Registry::updateStatus'   => '',
        'Registry::registryDoc'    => '',

        // ── Money out, team, income ─────────────────────────────────────────
        'Withdrawal' => 'withdrawal',
        'Withdrawal::index'               => 'member',   // list is scoped to the caller
        'Withdrawal::approvedWithdrawal'  => 'member',
        'Withdrawal::completedWithdrawal' => 'member',
        'Withdrawal::rejectedWithdrawal'  => 'member',
        'Withdrawal::history'             => 'member',
        'Withdrawal::newWithdrawalRequest' => 'member',

        'Withdrawal::downloadPdf'         => 'owner:withdrawal,withdrawal',
        'Withdrawal::generateInvoicePdf'  => 'owner:withdrawal,withdrawal',
        'Withdrawal::getDetails'          => 'owner:withdrawal,withdrawal',

        'Income::adminDirectIncome' => '',
        'Income::adminPassUpIncome' => '',
        'Income::adminRankIncome'   => '',
        'Income::updInc'            => '',

        'Team::userTreeView'        => 'owner:downline,staff',
        'Network::viewTree'         => 'owner:downline,staff',
        'Network::getTree'          => 'owner:downline,staff',

        'Dashboard::getUpcomingPayments' => '',
        'Dashboard::sendPaymentReminder' => '',
        'Dashboard::getCreditNotes'      => 'staff',
    ];

    /**
     * Plain links that change data. A page on another site could point a signed-in admin's browser at one,
     * so each is refused unless the request comes from this site's own pages (or was typed by the user).
     */
    public array $sameOriginOnly = [
        'Admin::generateTeamTotal', 'Rank::runAutoUpgrade', 'Registry::markMissedBookings', 'Banner::delete',
        'ProjectPlot::delete', 'ProjectPlot::release', 'ProjectPlot::reclaim', 'ProjectPlot::phaseDelete',
        'ProjectPlot::phaseToggle', 'ProjectPlot::useTestAreas', 'ProjectPlot::revertTestAreas', 'ProjectPlot::mapRemove',
        'CompanySetting::activateBank', 'CompanySetting::deleteBank', 'CompanySetting::deleteAddress',
    ];
}
