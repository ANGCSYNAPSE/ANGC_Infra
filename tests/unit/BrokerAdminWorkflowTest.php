<?php

namespace Tests\Unit;

use App\Controllers\UserController;
use App\Models\ActivityLogModel;
use App\Models\NotificationModel;
use App\Models\UserModel;
use App\Services\EmailService;
use App\Services\RegistrationNotifier;
use CodeIgniter\Email\Email;
use CodeIgniter\Test\CIUnitTestCase;
use Config\Services;
use ReflectionClass;

final class BrokerAdminWorkflowTest extends CIUnitTestCase
{
    protected function tearDown(): void
    {
        Services::reset();
        parent::tearDown();
    }

    private function controller(array $body, string $role = 'Admin'): UserController
    {
        session()->set(['role_name' => $role, 'user_id' => 1]);
        $controller = (new ReflectionClass(UserController::class))->newInstanceWithoutConstructor();
        $request = Services::incomingrequest();
        $request->setMethod('POST');
        $request->setBody(json_encode($body));
        $request->setGlobal('post', $body);
        $controller->initController($request, Services::response(), Services::logger());
        return $controller;
    }

    private function inject(object $target, string $property, mixed $value): void
    {
        (new ReflectionClass($target))->getProperty($property)->setValue($target, $value);
    }

    public function testApprovalPreservesPaymentRequirementAndAdminSession(): void
    {
        $controller = $this->controller(['user_id' => 42]);
        session()->set('verified', 4);
        $users = $this->getMockBuilder(UserModel::class)->disableOriginalConstructor()->onlyMethods(['find', 'update'])->getMock();
        $users->method('find')->with(42)->willReturn(['id' => 42, 'role_id' => 3, 'verified' => 0]);
        $users->expects($this->once())->method('update')->with(42, ['verified' => 2, 'profile_upd' => 1])->willReturn(true);
        $logs = $this->getMockBuilder(ActivityLogModel::class)->disableOriginalConstructor()->onlyMethods(['logActivity'])->getMock();
        $this->inject($controller, 'userModel', $users);
        $this->inject($controller, 'activityLogModel', $logs);
        $result = json_decode($controller->verifyProfile()->getBody(), true);
        $this->assertSame('success', $result['status']);
        $this->assertArrayHasKey('csrf', $result);
        $this->assertSame(4, session()->get('verified'));
    }

    public function testMemberCannotApproveAnotherAccount(): void
    {
        $controller = $this->controller(['user_id' => 42], 'User');
        $result = json_decode($controller->verifyProfile()->getBody(), true);
        $this->assertSame('error', $result['status']);
    }

    public function testEditResponseDoesNotExposeCredentials(): void
    {
        $controller = $this->controller([]);
        $users = $this->getMockBuilder(UserModel::class)->disableOriginalConstructor()->onlyMethods(['find'])->getMock();
        $users->method('find')->willReturn(['id' => 42, 'first_name' => 'Broker', 'password' => 'hash', 'token' => 'reset', 'email_code' => 'secret', 'sms_code' => 'secret']);
        $this->inject($controller, 'userModel', $users);
        $result = json_decode($controller->getUser(42)->getBody(), true);
        foreach (['password', 'token', 'email_code', 'sms_code'] as $secret) {
            $this->assertArrayNotHasKey($secret, $result['data']);
        }
        $this->assertSame('Broker', $result['data']['first_name']);
    }

    public function testAdminCanSetPasswordWithoutKycDocuments(): void
    {
        $controller = $this->controller(['user_id' => 42, 'password' => 'Example-Pass-123']);
        $users = $this->getMockBuilder(UserModel::class)->disableOriginalConstructor()->onlyMethods(['find', 'update', 'setValidationRule'])->getMock();
        $users->method('find')->willReturn(['id' => 42]);
        $users->expects($this->once())->method('update')->with(42, ['id' => 42, 'password' => 'Example-Pass-123'])->willReturn(true);
        $this->inject($controller, 'userModel', $users);
        $result = json_decode($controller->updateUser()->getBody(), true);
        $this->assertSame('success', $result['status']);
    }

    public function testBlankPasswordLeavesStoredPasswordAlone(): void
    {
        $controller = $this->controller(['user_id' => 42, 'password' => '']);
        $users = $this->getMockBuilder(UserModel::class)->disableOriginalConstructor()->onlyMethods(['find', 'update', 'setValidationRule'])->getMock();
        $users->method('find')->willReturn(['id' => 42]);
        $users->expects($this->once())->method('update')->with(42, ['id' => 42])->willReturn(true);
        $this->inject($controller, 'userModel', $users);
        $this->assertSame('success', json_decode($controller->updateUser()->getBody(), true)['status']);
    }

    public function testMembersCannotUseAdminPasswordEdit(): void
    {
        $controller = $this->controller(['user_id' => 1, 'password' => 'Example-Pass-123'], 'User');
        $users = $this->getMockBuilder(UserModel::class)->disableOriginalConstructor()->onlyMethods(['find', 'update'])->getMock();
        $users->method('find')->willReturn(['id' => 1]);
        $users->expects($this->never())->method('update');
        $this->inject($controller, 'userModel', $users);
        $this->assertSame('error', json_decode($controller->updateUser()->getBody(), true)['status']);
    }

    public function testUnverifiedListIncludesNewAndPaymentPendingMembers(): void
    {
        $this->assertListScope(false);
    }

    public function testEditUsersDoesNotFilterVerificationStatus(): void
    {
        $this->assertListScope(true);
    }

    private function assertListScope(bool $all): void
    {
        $controller = $this->controller([]);
        Services::incomingrequest()->setGlobal('get', $all ? ['scope' => 'all'] : []);
        $users = $this->getMockBuilder(UserModel::class)->disableOriginalConstructor()
            ->onlyMethods(['findAll'])->addMethods(['whereIn', 'where', 'orderBy'])->getMock();
        $filters = [];
        $users->method('whereIn')->willReturnCallback(function ($field, $values) use ($users, &$filters) {
            $filters[$field] = $values;
            return $users;
        });
        $users->method('orderBy')->willReturnSelf();
        $users->method('where')->willReturnCallback(function ($field, $value = null) use ($users, &$filters) {
            $filters[$field] = $value;
            return $users;
        });
        $users->method('findAll')->willReturn([]);
        $renderer = $this->getMockBuilder(\CodeIgniter\View\View::class)->disableOriginalConstructor()->onlyMethods(['setData', 'render'])->getMock();
        $renderer->method('setData')->willReturnSelf();
        $renderer->method('render')->willReturn('user list');
        Services::injectMock('renderer', $renderer);
        $this->inject($controller, 'userModel', $users);
        $this->assertSame('user list', $controller->list());
        $this->assertSame([3, 4], $filters['role_id']);
        if ($all) $this->assertArrayNotHasKey('verified', $filters);
        else $this->assertSame(3, $filters['verified !='], 'every member who is not verified yet');
    }

    public function testRegistrationNotifiesEveryAdminWithStableDedupKey(): void
    {
        $notifications = $this->getMockBuilder(NotificationModel::class)->disableOriginalConstructor()->onlyMethods(['notifyOnce'])->getMock();
        $captured = [];
        $notifications->expects($this->exactly(2))->method('notifyOnce')->willReturnCallback(function ($id, $payload, $key) use (&$captured) {
            $captured[] = [$id, $payload, $key];
            return 1;
        });
        $notifier = new class($notifications) extends RegistrationNotifier {
            protected function adminIds(): array { return [1, 8]; }
        };
        $notifier->registered(['id' => 42, 'role_id' => 3, 'first_name' => 'New', 'last_name' => 'Broker', 'broker_investor' => 'Broker']);
        $notifier->registered(['id' => 43, 'role_id' => 1, 'first_name' => 'Staff']);
        $this->assertSame([1, 8], array_column($captured, 0));
        $this->assertSame('user-registered-42', $captured[0][2]);
        $this->assertSame('/users/list', $captured[0][1]['link']);
    }

    public function testAcceptedReminderIsStillSuccessfulIfActivityLogFails(): void
    {
        $this->assertReminderResult(true, true);
    }

    public function testRejectedReminderReturnsFalse(): void
    {
        $this->assertReminderResult(false, false);
    }

    private function assertReminderResult(bool $transportResult, bool $logFails): void
    {
        $email = $this->getMockBuilder(Email::class)->disableOriginalConstructor()->onlyMethods(['send', 'printDebugger', 'clear'])->getMock();
        $email->method('send')->with(false)->willReturn($transportResult);
        $email->method('printDebugger')->willReturn('SMTP test result');
        $logs = $this->getMockBuilder(ActivityLogModel::class)->disableOriginalConstructor()->onlyMethods(['logErrorActivity'])->getMock();
        if ($logFails) $logs->method('logErrorActivity')->willThrowException(new \RuntimeException('Log unavailable'));
        $service = (new ReflectionClass(EmailService::class))->newInstanceWithoutConstructor();
        $this->inject($service, 'activityLogModel', $logs);
        $method = (new ReflectionClass($service))->getMethod('sendReminder');
        $this->assertSame($transportResult, $method->invoke($service, $email, 'Test reminder'));
    }
}
