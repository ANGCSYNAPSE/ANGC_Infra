<?php

namespace Tests\Unit;

use App\Controllers\SettingController;
use App\Filters\AccessFilter;
use App\Models\AddonUserModel;
use App\Models\UserModel;
use App\Services\LoginThrottle;
use App\Services\PrivateFileMover;
use App\Services\WithdrawalService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\Mock\MockCache;

/** Bug report of 27 Nov 2026: the rules that can be checked without the real database. */
final class SecurityFixesTest extends CIUnitTestCase
{
    public function testSavedSecretsAreNeverHandedToAPage(): void
    {
        $out = SettingController::withoutSecrets(['razorpay_key_id' => 'rzp_test_x', 'razorpay_key_secret' => 's3cret', 'sms_api_key' => '']);

        $this->assertSame('rzp_test_x', $out['razorpay_key_id']);
        $this->assertSame('', $out['razorpay_key_secret']);
        $this->assertTrue($out['razorpay_key_secret_saved']);
        $this->assertFalse($out['sms_api_key_saved']);
        $this->assertStringNotContainsString('s3cret', json_encode($out));
        foreach (['settings/integrations', 'settings/mailsettings'] as $view) {
            $src = file_get_contents(APPPATH . "Views/{$view}.php");
            foreach (SettingController::SECRET_KEYS as $key) {
                $this->assertDoesNotMatchRegularExpression("/\\['{$key}'\\]\\s*\\?\\?\\s*''/", $src, "{$view} prints {$key}");
            }
        }
    }

    public function testABlankSecretKeepsTheSavedOne(): void
    {
        $this->assertNull(SettingController::postedSecret('  ', false));
        $this->assertSame('new', SettingController::postedSecret(' new ', false));
        $this->assertSame('', SettingController::postedSecret('ignored', true));
    }

    public function testLinksThatChangeDataMustComeFromThisSite(): void
    {
        $this->assertTrue(AccessFilter::sameOrigin('same-origin', '', 'angcinfra.com'));
        $this->assertTrue(AccessFilter::sameOrigin('none', '', 'angcinfra.com'));
        $this->assertFalse(AccessFilter::sameOrigin('cross-site', 'https://angcinfra.com/x', 'angcinfra.com'));
        $this->assertFalse(AccessFilter::sameOrigin('same-site', '', 'angcinfra.com'));
        $this->assertTrue(AccessFilter::sameOrigin('', 'https://angcinfra.com/banners', 'angcinfra.com'));
        $this->assertTrue(AccessFilter::sameOrigin('', 'http://127.0.0.1:8097/banners', '127.0.0.1', '127.0.0.1:8097'));
        $this->assertFalse(AccessFilter::sameOrigin('', 'https://evil.example/', 'angcinfra.com'));
        $this->assertFalse(AccessFilter::sameOrigin('', '', 'angcinfra.com'));
        foreach (config('Access')->sameOriginOnly as $action) {
            [$c, $m] = explode('::', $action);
            $this->assertTrue(method_exists("App\\Controllers\\{$c}Controller", $m), $action);
        }
    }

    public function testSavingAProfileNeverApprovesAnything(): void
    {
        $this->assertSame(2, UserModel::statusAfterProfileSave(0, false));
        $this->assertSame(3, UserModel::statusAfterProfileSave(2, true));
        $this->assertSame(1, UserModel::statusAfterProfileSave(5, true), 'a rejected profile goes back to review');
        foreach ([1, 3, 11, 12] as $waiting) {
            $this->assertNull(UserModel::statusAfterProfileSave($waiting, true), "status {$waiting}");
        }
        $this->assertNull(UserModel::profileTypeChange('Investor', 'Broker'));
        $this->assertNull(UserModel::profileTypeChange('Broker', 'Investor'));
        $this->assertSame('Broker', UserModel::profileTypeChange('NA', 'Broker'));
        $this->assertNull(UserModel::profileTypeChange(null, 'Admin'));
    }

    public function testMembersCannotSendHtml(): void
    {
        $f = [\App\Filters\NoMarkupFilter::class, 'hasMarkup'];
        $this->assertTrue($f(['first_name' => '<img src=x onerror=alert(1)>']));
        $this->assertTrue($f(['rows' => [['note' => 'ok </script>']]]));
        $this->assertFalse($f(['note' => 'paid < 5 lakh, > 1', 'address' => 'Plot 4 <- gate', 'password' => '<Str0ng!>']));
        $this->assertContains('access', config('Filters')->globals['before']);
        $this->assertArrayHasKey('nomarkup', config('Filters')->globals['before']);
        // a visitor's enquiry is never refused for its wording
        $this->assertContains('api/lead.php', config('Filters')->globals['before']['nomarkup']['except']);
    }

    public function testWrongPasswordsPauseSignIn(): void
    {
        $t = new LoginThrottle(new MockCache());
        for ($i = 0; $i < 4; $i++) {
            $t->failed('a@x.com', '1.1.1.1');
        }
        $this->assertSame(0, $t->waitSeconds('a@x.com', '1.1.1.1'));
        $t->failed('A@x.com ', '1.1.1.1');
        $this->assertGreaterThan(0, $t->waitSeconds('a@x.com', '1.1.1.1'));
        $this->assertSame(0, $t->waitSeconds('a@x.com', '2.2.2.2'), 'the owner elsewhere can still sign in');
        $t->succeeded('a@x.com', '1.1.1.1');
        $this->assertSame(0, $t->waitSeconds('a@x.com', '1.1.1.1'));
        for ($i = 0; $i < 100; $i++) {
            $t->failed("user{$i}@x.com", '3.3.3.3');
        }
        $this->assertGreaterThan(0, $t->waitSeconds('new@x.com', '3.3.3.3'), 'one address guessing many accounts');
    }

    public function testAWithdrawalAmountMustMatchIncomeRowsExactly(): void
    {
        $rows = [['id' => 1, 'income_amount' => '600.10'], ['id' => 2, 'income_amount' => '399.90'], ['id' => 3, 'income_amount' => '800']];

        $this->assertSame([1, 2], array_column((array) WithdrawalService::findExactIncomeMatch($rows, 1000.0), 'id'));
        $this->assertFalse(WithdrawalService::findExactIncomeMatch($rows, 900.0));
    }

    public function testAddOnIdentityDocumentsAreLinkedThroughTheGuard(): void
    {
        $out = AddonUserModel::withDocLinks(['id' => 7, 'panimage' => 'secure:abc.PDF', 'aadharfimage' => '', 'picture' => 'uploads/p.png']);

        $this->assertSame('secure/addon-doc/7/pan?file=.pdf', $out['panimage']);
        $this->assertSame('', $out['aadharfimage']);
        $this->assertSame('uploads/p.png', $out['picture']);
    }

    public function testNewDocumentsAreNotSavedInTheWebFolder(): void
    {
        foreach (['PropertyController', 'Api/PropertyController', 'WithdrawalController'] as $file) {
            $src = file_get_contents(APPPATH . "Controllers/{$file}.php");
            $this->assertDoesNotMatchRegularExpression("#uploads/(refunds|withdrawals)/'\\s*[.;)]#", $src, $file);
        }
    }

    public function testOldPublicDocumentsMoveIntoPrivateStorage(): void
    {
        $web     = WRITEPATH . 'cache/mover-web-' . bin2hex(random_bytes(4));
        $private = $web . '-private';
        mkdir($web . '/uploads/refunds', 0775, true);
        file_put_contents($web . '/uploads/pan1.png', 'PAN');
        file_put_contents($web . '/uploads/refunds/r.pdf', 'REFUND');
        file_put_contents($web . '/uploads/photo.png', 'PHOTO');
        $db = \Config\Database::connect(['DBDriver' => 'SQLite3', 'database' => ':memory:', 'DBPrefix' => ''], false);
        $db->query('CREATE TABLE users (id INTEGER, panimage TEXT, aadharfimage TEXT, aadharbimage TEXT, picture TEXT)');
        $db->query('CREATE TABLE refunds (id INTEGER, request_document TEXT)');
        $db->query("INSERT INTO users VALUES (1, 'uploads/pan1.png', 'uploads/gone.png', 'secure:x.png', 'uploads/photo.png')");
        $db->query("INSERT INTO refunds VALUES (5, 'public/uploads/refunds/r.pdf')");

        $mover = new PrivateFileMover($db, $web, $private);
        $this->assertSame(['moved' => 2, 'missing' => 1], $mover->run());
        $this->assertSame('secure:pan1.png', $db->table('users')->get()->getRow()->panimage);
        $this->assertSame('secure:r.pdf', $db->table('refunds')->get()->getRow()->request_document);
        $this->assertSame('PAN', file_get_contents($private . '/pan1.png'));
        $this->assertFileDoesNotExist($web . '/uploads/pan1.png');
        $this->assertFileExists($web . '/uploads/photo.png', 'profile photos stay public');
        $this->assertSame(['moved' => 0, 'missing' => 1], $mover->run(), 'safe to run again');

        helper('filesystem');
        delete_files($web, true);
        delete_files($private, true);
    }

    /** Removing dead routes once took the company bank screens with them. */
    public function testCompanySettingScreensKeepTheirRoutes(): void
    {
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');
        foreach (['index', 'updateGeneral', 'addAddress', 'updateAddress', 'deleteAddress', 'updateRefundForm',
            'addBankAccount', 'updateBank', 'activateBank', 'deleteBank'] as $method) {
            $this->assertMatchesRegularExpression('#CompanySettingController::' . $method . "\\b#", $routes, $method);
        }
        $this->assertStringContainsString("'SettingController::updateTaxSettings'", $routes);
    }

    public function testDeadAndUnsafeRoutesAreGone(): void
    {
        $routes = file_get_contents(APPPATH . 'Config/Routes.php');
        foreach (['AdminController::backup', 'WithdrawalController::ma/', 'WithdrawalController::edit/', 'PaymentController::delete/',
            'PaymentController::store\'', 'SaleController::', 'SettingsController::', 'DataTablesController::'] as $handler) {
            $this->assertDoesNotMatchRegularExpression('#(?m)^\s*\$routes->[^\n]*(?<![A-Za-z])' . preg_quote($handler, '#') . '#', $routes, $handler);
        }
    }

    /** On strict MySQL, grouping by u.id alone made the team report fail (empty list, or an error page). */
    public function testTeamReportGroupsByEveryJoinedKey(): void
    {
        $model = file_get_contents(APPPATH . 'Models/UserModel.php');
        $this->assertStringContainsString("groupBy('u.id, s.id, r.rank_id, sr.rank_id')", $model);
    }

    /** A member with an incomplete profile saw only "Please log in" instead of the reason. */
    public function testIncompleteProfileSignInShowsItsReason(): void
    {
        $auth = file_get_contents(APPPATH . 'Controllers/AuthController.php');
        $this->assertMatchesRegularExpression("#'ERROR A01: [^<']+'\);.{0,400}?redirect\(\)->to\('/login'\)#s", $auth);
    }

    /** Member text reached staff screens unescaped: a name with quotes could run script as the admin. */
    public function testMemberTextCannotBecomeScript(): void
    {
        $f = [\App\Filters\NoMarkupFilter::class, 'hasMarkup'];
        $this->assertTrue($f(['first_name' => 'Ravi" onfocus="alert(1)']));
        $this->assertTrue($f(['bankbranch' => "x' onmouseover = 'alert(1)"]));
        $this->assertFalse($f(['address' => 'Plot "A" Block, online payment = yes', 'note' => "Son's office on 2nd floor"]));
        $this->assertStringContainsString("\$u[\$field] = esc(", file_get_contents(APPPATH . 'Controllers/NetworkController.php'));
        foreach (['users/form', 'userbank/form'] as $view) {
            $this->assertDoesNotMatchRegularExpression("#<\\?= old\\('\\w+', \\$\\w+\\['\\w+'\\] \\?\\? ''\\) \\?>#", file_get_contents(APPPATH . 'Views/' . $view . '.php'), $view);
        }
        $this->assertDoesNotMatchRegularExpression("#\\? \\\$user\\['\\w+'\\] :#", file_get_contents(APPPATH . 'Views/profile/verify.php'));
    }

    /** A privately stored company PAN was linked by its storage name, so the link opened nothing. */
    public function testCompanyPanOpensThroughItsGuardedAddress(): void
    {
        foreach (['profile/index', 'profile/viewuser'] as $view) {
            $html = file_get_contents(APPPATH . 'Views/' . $view . '.php');
            $this->assertStringContainsString("site_url('secure/gst-pan/'", $html, $view);
            $this->assertStringNotContainsString("<?= base_url(\$gstRecord['company_pan_image']) ?>", $html, $view);
        }
    }

    /** textContent-based escapers kept quotes, which is enough to break out of an attribute. */
    public function testScriptEscapersCoverQuotes(): void
    {
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(APPPATH . 'Views', \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            $this->assertDoesNotMatchRegularExpression('#\.textContent\s*=[^;]+;\s*return \w+\.innerHTML#', file_get_contents((string) $file), (string) $file);
        }
    }

    public function testResetMailsAreLimitedPerAddress(): void
    {
        $email = 'limit' . random_int(1, PHP_INT_MAX) . '@x.com';
        for ($i = 0; $i < 3; $i++) {
            $this->assertTrue(LoginThrottle::mayEmail('reset', $email, '9.9.9.9'));
        }
        $this->assertFalse(LoginThrottle::mayEmail('reset', ' ' . strtoupper($email), '8.8.8.8'), 'another browser does not reset it');
        $this->assertTrue(LoginThrottle::mayEmail('verify', $email, '9.9.9.9'), 'each form counts its own');
    }

    /** The database kept the very value that opens the reset page, and a new password ended no other sign-in. */
    public function testLinkTokensAreHashedAndPasswordChangesEndSignIns(): void
    {
        $this->assertSame(hash('sha256', 'abc'), \App\Models\UserModel::linkHash('abc'));
        foreach (['AuthController', 'CheckoutController'] as $name) {
            $code = file_get_contents(APPPATH . 'Controllers/' . $name . '.php');
            $this->assertStringNotContainsString("where('token',", $code, $name);
            $this->assertDoesNotMatchRegularExpression("#'token'\\s*=>\\s*\\\$token,\\s*\\n\\s*'token_expires_at'#", $code, $name);
        }
        $this->assertStringContainsString("protected \$afterUpdate  = ['endOtherSignIns'];", file_get_contents(APPPATH . 'Models/UserModel.php'));
        $this->assertStringContainsString("'password_mark'", file_get_contents(APPPATH . 'Filters/SessionSyncFilter.php'));
    }

    /** Commission follows the member's referrer, so the referrer is never read from the request. */
    public function testPaymentSponsorIsNotTakenFromTheForm(): void
    {
        $this->assertStringNotContainsString("\$post['sponsor'],\n                    'payment_date'", str_replace("\r\n", "\n", file_get_contents(APPPATH . 'Controllers/PaymentController.php')));
        $this->assertDoesNotMatchRegularExpression("#(?m)^\\s*'sponsor_id'\\s*=>\\s*\\\$post\\[#", file_get_contents(APPPATH . 'Controllers/PaymentController.php'));
    }

    /** With the first project deleted or re-created the rank job found no ladder and promoted nobody. */
    public function testRankJobReadsTheLadderWhereTheRanksAre(): void
    {
        $job = file_get_contents(APPPATH . 'Commands/AutoUpgradeRankCommand.php');
        $this->assertStringContainsString('canonicalProjectId()', $job);
        $this->assertStringNotContainsString("->where('project_id', \$defaultProjectId)", $job);
    }

    /** The unpaid part of a part payment was stuck for good; only the approved part is payable. */
    public function testPartPaymentPaysOnlyTheApprovedPart(): void
    {
        $open = ['status' => 'processing', 'comments' => 'Part payment of Rs.2,000 released by admin.', 'amount_released' => '2000', 'amount_requested' => '5000', 'adjusted_against_creditnote' => '500'];
        $this->assertSame(2500.0, \App\Services\WithdrawalService::payableTotal($open));
        foreach ([['status' => 'completed'], ['status' => 'pending'], ['amount_released' => null], ['comments' => 'monthly payout']] as $other) {
            $this->assertSame(5000.0, \App\Services\WithdrawalService::payableTotal($other + $open), json_encode($other));
        }
    }

    /** A refunded plot stayed sold, and a reversed sale kept owing its late fee. */
    public function testCancelledSalesGiveBackInventoryAndFees(): void
    {
        $refund = file_get_contents(APPPATH . 'Services/RefundService.php');
        foreach (['releaseForSale($saleId)', 'releaseKhasraUnits($projectId, $unitsToRefund)', 'still waiting to be checked'] as $needed) {
            $this->assertStringContainsString($needed, $refund);
        }
        $payments = file_get_contents(APPPATH . 'Controllers/PaymentController.php');
        $this->assertStringContainsString("'Sale reversed')", $payments);
        $this->assertStringNotContainsString('deallocateUnitsFromKhasras', $payments);
        $this->assertTrue(method_exists(\App\Models\ProjectModel::class, 'releaseKhasraUnits'));
    }

    /** Owner's rules of 28 November: registry blocks refunds, reversal recovers, unchecked money does not count. */
    public function testRefundReversalAndLateFeeRules(): void
    {
        $this->assertTrue(\App\Services\RefundService::registryDone([['registry_status' => 1]]));
        $this->assertFalse(\App\Services\RefundService::registryDone([['registry_status' => 0]]), 'no member and project: nothing to look up');
        $this->assertStringContainsString('clawbackCommissions((string) $saleId, null, 1.0, false)', file_get_contents(APPPATH . 'Controllers/PaymentController.php'));
        $penalty = file_get_contents(APPPATH . 'Services/PenaltyService.php');
        $this->assertDoesNotMatchRegularExpression("#status IN \('New','AVerified'#", $penalty);
    }
}
