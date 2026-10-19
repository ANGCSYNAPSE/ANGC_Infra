<?php

namespace App\Services {
    // Prevent acknowledgement delivery during this isolated controller check.
    class EmailService
    {
        public static array $calls = [];
        public function sendPaymentAckEmail(...$args) { self::$calls[] = $args; }
    }
}

namespace {
    define('ENVIRONMENT', 'development');
    define('FCPATH', dirname(__DIR__) . '/public/');
    chdir(dirname(__DIR__));
    require 'app/Config/Paths.php';
    $paths = new Config\Paths();
    require $paths->systemDirectory . '/Boot.php';
    CodeIgniter\Boot::bootConsole($paths);
    // Real UploadedFile instance representing an upload rejected by PHP's size limit.
    service('superglobals')->setFilesArray(['payment_pic' => [
        'name' => 'receipt.png', 'type' => 'image/png', 'tmp_name' => '',
        'error' => UPLOAD_ERR_INI_SIZE, 'size' => 0,
    ]]);
    $request = Config\Services::incomingrequest(config('App'), false);
    Config\Services::injectMock('request', $request);
    $request->setMethod('POST');
    session()->set('user_id', 123);

    class RegistrationControllerCheck extends App\Controllers\PaymentController
    {
        public object $payments;
        public function __construct(bool $insertSucceeds)
        {
            $this->userModel = new class {
                public function find($id) { return ['id' => $id, 'broker_investor' => 'Broker', 'email' => 'test@example.invalid', 'first_name' => 'Test', 'last_name' => 'Broker']; }
            };
            $this->projectModel = new class {
                public function __call($name, $args) { throw new \RuntimeException('Registration accessed project model: ' . $name); }
            };
            $this->payments = $this->paymentModel = new class($insertSucceeds) {
                public array $rows = [];
                public function __construct(private bool $succeeds) {}
                public function select(...$args) { return $this; }
                public function where(...$args) { return $this; }
                public function orderBy(...$args) { return $this; }
                public function first() { return null; }
                public function insert($row) { $this->rows[] = $row; return $this->succeeds; }
            };
            $this->couponModel = new class {
                public function incrementUsage(...$args) { return true; }
            };
        }
    }

    foreach ([true, false] as $insertSucceeds) {
        session()->remove(['success', 'error']);
        App\Services\EmailService::$calls = [];
        $request->setGlobal('post', [
            'project_id' => '0', 'is_registration' => '1',
            'amount_billed' => '5100', 'amount_paid' => '5100', 'sold_units' => '0',
            'is_coupon' => '1', 'transid' => 'TEST-REG-000001', 'coupon_applied_amount' => '5100',
            'plan' => 'broker', 'plan_name' => 'broker', 'sponsor' => '1', 'apinv' => '1',
        ]);
        $request->setGlobal('request', $request->getPost());
        $controller = new RegistrationControllerCheck($insertSucceeds);
        $controller->initController($request, service('response'), service('logger'));
        $response = $controller->createPayment();
        if (count($controller->payments->rows) !== 1 || $controller->payments->rows[0]['project_id'] !== 0) {
            throw new RuntimeException('Registration payment data was not prepared correctly: ' . json_encode([
                'rows' => $controller->payments->rows,
                'errors' => service('validation')->getErrors(),
                'error' => session()->getFlashdata('error'),
            ]));
        }
        if ($insertSucceeds !== (bool) session()->getFlashdata('success')
            || $insertSucceeds === (bool) session()->getFlashdata('error')) {
            throw new RuntimeException('Incorrect payment result feedback.');
        }
        if (count(App\Services\EmailService::$calls) !== ($insertSucceeds ? 1 : 0)) {
            throw new RuntimeException('Acknowledgement must only follow a successful insert.');
        }
        if ($insertSucceeds && App\Services\EmailService::$calls[0][6] !== 'Broker Registration') {
            throw new RuntimeException('Registration acknowledgement label is incorrect.');
        }
    }
    foreach ([['transid' => 'short'], ['is_coupon' => '0', 'paymentMethod' => 'Bank Transfer']] as $invalid) {
        session()->remove(['success', 'error']);
        App\Services\EmailService::$calls = [];
        $post = array_replace($request->getPost(), ['transid' => 'TEST-REG-000001', 'is_coupon' => '1'], $invalid);
        $request->setGlobal('post', $post);
        $request->setGlobal('request', $post);
        service('superglobals')->setPostArray($post);
        $controller = new RegistrationControllerCheck(true);
        $controller->initController($request, service('response'), service('logger'));
        $response = $controller->createPayment();
        if ($controller->payments->rows !== [] || App\Services\EmailService::$calls !== []) {
            throw new RuntimeException('Invalid submission recorded a payment or sent an acknowledgement.');
        }
        if (!is_string(session()->getFlashdata('error')) || session()->getFlashdata('error') === ''
            || !str_ends_with($response->getHeaderLine('Location'), '/properties/purchase')) {
            throw new RuntimeException('Missing validation error or purchase-page redirect.');
        }
        if ((session()->get('_ci_old_input')['post']['transid'] ?? null) !== $post['transid']) {
            throw new RuntimeException('Failed submission did not preserve entered values.');
        }
        serialize(session()->get()); // Must not contain validator/request/upload objects.
    }
    session_write_close();
    echo "PASS: registration success/failure, invalid reference and oversized upload, error feedback, session serialization; no database writes or messages sent.\n";
}
