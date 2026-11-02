<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;

/**
 * One login page for everyone: staff who sign in on /login go through the admin sign-in, not a bounce to /admin/login.
 *
 * @internal
 */
final class SingleLoginTest extends CIUnitTestCase
{
    public function testStaffOnMemberLoginAreSignedInAsAdmin(): void
    {
        $src = str_replace("\r\n", "\n", (string) file_get_contents(APPPATH . 'Controllers/AuthController.php'));   // either line ending
        $member = substr($src, strpos($src, 'public function authenticate()'), 3000);

        $this->assertStringContainsString("if (\$isStaff) {\n            return \$this->adminAuthenticate();", $member);
        $this->assertStringNotContainsString('Administrators must sign in via the admin login.', $src);
        $this->assertStringContainsString("return redirect()->to('/login')->with('success', 'You have been logged out.');", $src);
    }
}
