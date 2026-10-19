<?php

namespace Tests\Unit;

use App\Controllers\UserController;
use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

/**
 * Admin → Users → Unverified Users: the list and the Edit dialog.
 *
 * ── THE BUGS THESE GUARD ─────────────────────────────────────────────────────
 * 1. The list was findAll(): the admin (and any staff account) appeared among
 *    the members and was editable there. It is now restricted to member roles.
 * 2. Saving the Edit dialog always said "Failed to update user." — the model's
 *    is_unique[users.email,id,{id}] never had an `id` to substitute, so the
 *    row collided with ITSELF, and a member's profile dialog (which posts no
 *    identity fields) was told first_name/email/mobile were "required".
 *
 * These pin the behaviour by method, not by exact line shape, so the ongoing
 * refactor of this controller can move code around without silently dropping
 * the admin-exclusion, the self-collision fix or the ownership guard.
 */
final class AdminEditUserTest extends CIUnitTestCase
{
    private static function method(string $class, string $method): string
    {
        $r     = (new ReflectionClass($class))->getMethod($method);
        $lines = file($r->getFileName());

        return implode('', array_slice($lines, $r->getStartLine() - 1, $r->getEndLine() - $r->getStartLine() + 1));
    }

    // ── The list holds members only ───────────────────────────────────────

    public function testTheUnverifiedListIsRestrictedToMemberRoles(): void
    {
        // list() delegates to the shared renderer; the member-role filter lives there.
        $src = self::method(UserController::class, 'renderUserList');

        $this->assertStringContainsString("whereIn('role_id', self::MEMBER_ROLE_IDS)", $src);
        $this->assertStringNotContainsString('$this->userModel->findAll()', $src, 'findAll() is what listed the admin');

        $roles = (new ReflectionClass(UserController::class))->getConstant('MEMBER_ROLE_IDS');
        $this->assertSame([3, 4], $roles, 'User and Company only — never Admin (1)');
        $this->assertNotContains(1, $roles);
    }

    // ── The edit dialog can save ──────────────────────────────────────────

    /** The model's {id} placeholder is fed, so a row no longer collides with itself. */
    public function testTheUpdatePassesTheRowIdToTheUniquenessPlaceholder(): void
    {
        $src = self::method(UserController::class, 'updateUser');
        // Per-field uniqueness excludes THIS row's id.
        $this->assertStringContainsString('is_unique[users.email,id,{$id}]', $src);

        $rules = (new ReflectionClass(UserModel::class))->getDefaultProperties()['validationRules'];
        $this->assertArrayHasKey('id', $rules, 'CI refuses a placeholder whose field has no rule');
        $this->assertStringContainsString('is_unique[users.email,id,{id}]', $rules['email']);

        $allowed = (new ReflectionClass(UserModel::class))->getDefaultProperties()['allowedFields'];
        $this->assertNotContains('id', $allowed, 'id is for validation only — it must never be written');
    }

    /** Identity fields are validated/written only when the dialog actually sent them. */
    public function testIdentityFieldsAreOptionalSoTheProfileDialogCanSave(): void
    {
        $src = self::method(UserController::class, 'updateUser');

        $this->assertStringContainsString('if ($this->request->getPost($field) !== null) {', $src);
        $this->assertStringContainsString('$sentIdentity', $src);
    }

    /** A member may only ever edit their own row. */
    public function testAMemberMayOnlyUpdateTheirOwnRow(): void
    {
        $src = self::method(UserController::class, 'updateUser');

        $this->assertStringContainsString("\$id !== (int) session()->get('user_id')", $src);
        $this->assertStringContainsString('You can only update your own profile.', $src);
    }

    /** Every JSON answer carries a fresh CSRF hash so a second save is not a 403. */
    public function testResponsesCarryTheFreshCsrfHash(): void
    {
        $src = self::method(UserController::class, 'updateUser');
        $this->assertStringContainsString('csrf_hash()', $src);
    }
}
