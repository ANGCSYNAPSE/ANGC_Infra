<?php

// Local integration check. All inserted project data is rolled back.
define('ENVIRONMENT', 'development');
define('FCPATH', dirname(__DIR__) . '/public/');
chdir(dirname(__DIR__));
require 'app/Config/Paths.php';
$paths = new Config\Paths();
require $paths->systemDirectory . '/Boot.php';
CodeIgniter\Boot::bootConsole($paths);
$request = Config\Services::incomingrequest(config('App'), false);
Config\Services::injectMock('request', $request);
$request->setMethod('POST');
$request->setHeader('Referer', base_url('projects/create'));
$db = db_connect();
if (!in_array($db->hostname, ['localhost', '127.0.0.1'], true)) {
    throw new RuntimeException('Run only against a local database.');
}
session()->start();
$check = static function ($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
};
$routes = service('routes')->getRoutes('POST');
$check(isset($routes['projects/store']), 'Create POST route missing.');
$name = 'Creation regression ' . bin2hex(random_bytes(6));
$post = [
    'project_name' => $name, 'project_type' => 'unit',
    'project_size' => '100', 'project_size_unit' => 'Sq. Meters',
    'total_units' => '100', 'unit_base_price' => '1000',
    'project_base_percent' => '0', 'min_withdrawal_value' => '500', 'units_sold' => '0',
    'description' => '<p>Form description</p>',
    'khasra_no' => ['TEST-1'], 'khasra_units' => ['100'], 'khasra_sold' => ['0'],
    'tier_start' => ['1'], 'tier_end' => ['100'], 'tier_value' => ['0.5'], 'tier_step' => ['10'],
];
$submit = static function (array $data) use ($request) {
    $request->setGlobal('post', $data);
    $controller = new App\Controllers\ProjectController();
    $controller->initController($request, service('response'), service('logger'));
    return $controller->create();
};
$db->transBegin();
try {
    $response = $submit($post);
    $row = $db->table('projects')->where('project_name', $name)->get()->getRowArray();
    $check($row !== null, 'Valid project was not inserted: ' . json_encode(session()->getFlashdata()));
    $check(str_ends_with($response->getHeaderLine('Location'), '/projects/list'), 'Missing success redirect.');
    $check($row['description'] === $post['description'], 'Description not saved.');
    $check((int) $row['price_increase_threshold'] === 500, 'Required pricing defaults missing.');
    $check($db->table('project_khasra_details')->where('project_id', $row['id'])->countAllResults() === 1, 'Khasra missing.');
    $check($db->table('project_pricing_tiers')->where('project_id', $row['id'])->countAllResults() === 1, 'Tier missing.');
    $canonical = $db->table('projects')->orderBy('id')->get(1)->getRowArray();
    $check($db->table('ranks')->where('project_id', $row['id'])->countAllResults()
        === $db->table('ranks')->where('project_id', $canonical['id'])->countAllResults(), 'Ranks not copied.');
    foreach ([['project_name' => ''], ['units_sold' => '101'], ['tier_step' => ['0']], ['khasra_sold' => ['101']]] as $invalid) {
        $count = $db->table('projects')->countAllResults();
        $submit(array_replace($post, $invalid));
        $check($db->table('projects')->countAllResults() === $count, 'Invalid project was inserted.');
        $check((bool) (session()->getFlashdata('error') ?: session()->getFlashdata('errors')), 'Validation feedback missing.');
    }
    $html = view('projects/createform');
    $check(str_contains($html, 'action="' . base_url('projects/store') . '"'), 'Retry form action is incorrect.');
    $check(str_contains($html, 'value="' . $name . '"'), 'Retry form lost the project name.');
    $check(str_contains($html, 'alert alert-danger'), 'Retry form does not show validation feedback.');
} finally {
    $db->transRollback();
}
$check($db->table('projects')->where('project_name', $name)->countAllResults() === 0, 'Test data rollback failed.');
echo "PASS: create route, project, description, pricing, khasra, ranks, invalid submissions, rollback.\n";
