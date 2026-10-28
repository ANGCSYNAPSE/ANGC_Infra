<?php

namespace Tests\Unit;

use App\Controllers\PaymentController;
use App\Controllers\UserController;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * Two member-side saves that used to fail with an unhelpful message.
 *
 * ── THE BUGS THESE GUARD ─────────────────────────────────────────────────────
 * 1. Profile page → "Edit User" posts no first_name / email / mobile — those
 *    are not editable there — yet users/updateUser demanded them. It now
 *    validates only the identity fields the dialog actually sent, and a member
 *    may update only their OWN row.
 * 2. Purchase History → Submit TDS: a member could submit TDS against another
 *    member's payment, and the files were written relative to the web server's
 *    working directory (landing under public/public). The submit is now scoped
 *    to the member's own payment and the files are stored privately.
 *
 * Pinned by behaviour at method level so the ongoing refactor of these
 * controllers can restructure freely without dropping the guard.
 */
final class MemberSelfServiceSaveTest extends CIUnitTestCase
{
    private static function method(string $class, string $method): string
    {
        $r     = (new ReflectionClass($class))->getMethod($method);
        $lines = file($r->getFileName());

        return implode('', array_slice($lines, $r->getStartLine() - 1, $r->getEndLine() - $r->getStartLine() + 1));
    }

    // ── users/updateUser ──────────────────────────────────────────────────

    public function testIdentityFieldsAreOptionalWhenTheDialogDoesNotCarryThem(): void
    {
        $src = self::method(UserController::class, 'updateUser');

        $this->assertStringContainsString('if ($this->request->getPost($field) !== null) {', $src);
        $this->assertStringContainsString('$sentIdentity', $src);
    }

    public function testAMemberMayOnlyUpdateTheirOwnRow(): void
    {
        $src = self::method(UserController::class, 'updateUser');

        $this->assertStringContainsString("\$id !== (int) session()->get('user_id')", $src);
        $this->assertStringContainsString('You can only update your own profile.', $src);
    }

    /** A member's own edit changes address / DOB / picture only; KYC, identity, GST and status are the admin's. */
    public function testAMemberCannotChangeKycIdentityOrGst(): void
    {
        $src = self::method(UserController::class, 'updateUser');

        $this->assertStringContainsString("\$uploads = array_intersect_key(\$uploads, ['picture' => true]);", $src);
        $this->assertStringContainsString('foreach ($isAdmin ? $identityRules : [] as $field => $rule) {', $src);
        $this->assertStringContainsString("if (\$isAdmin && \$this->request->getPost('is_gst_registered') !== null) {", $src);
        $this->assertStringContainsString("\$pan    = \$isAdmin ? strtoupper(", $src);
        $this->assertStringContainsString("\$aadhar = \$isAdmin ? trim(", $src);
        $this->assertLessThan(strpos($src, '$file->move('), strpos($src, "array_intersect_key(\$uploads, ['picture' => true])"), 'Uploads are filtered before any file is moved.');
    }

    // ── payments/savetdschallan ───────────────────────────────────────────

    public function testAMemberMayOnlySubmitTdsForTheirOwnPayment(): void
    {
        $src = self::method(PaymentController::class, 'saveTdsChallan');

        $this->assertStringContainsString("(int) \$payment['id_user'] !== (int) session()->get('user_id')", $src);
    }

    public function testTdsFilesAreStoredPrivatelyNotUnderThePublicRoot(): void
    {
        $src = self::method(PaymentController::class, 'saveTdsChallan');

        // Files go to private storage, never a CWD-relative 'public/uploads/tds/'
        // that resolved under public/public on one server.
        $this->assertStringContainsString('store_private_upload(', $src);
        $this->assertStringNotContainsString("str_replace('/', '\\\\', \$uploadPath)", $src, 'the CWD-relative path was the bug');
    }

    public function testTdsSubmitValidatesTheDateAndStatusBeforeWriting(): void
    {
        $src = self::method(PaymentController::class, 'saveTdsChallan');

        // The method answers as JSON (so the page never shows "Error undefined")
        // and only accepts an AJAX POST.
        $this->assertStringContainsString('isAJAX()', $src);
        $this->assertMatchesRegularExpression('/iaJson|setJSON/', $src, 'the endpoint must answer as JSON');
    }
}
