<?php
namespace CodeIgniter { class Model {} }
namespace App\Controllers { class BaseController {} }
namespace {
require __DIR__ . '/../app/Models/PaymentPlanModel.php';
require __DIR__ . '/../app/Controllers/PaymentPlanController.php';
require __DIR__ . '/../app/Services/PlanScheduleEngine.php';
use App\Models\PaymentPlanModel as Plan;
use App\Controllers\PaymentPlanController as Controller;
function check($condition, $message) { if (!$condition) throw new \RuntimeException($message); }
class SectionPlanStore extends Plan {
    public array $rows = [];
    public function currentForSection(int $projectId, string $kind): array {
        return self::forSection(array_values(array_filter($this->rows, fn($r) => $r['project_id'] === $projectId)), $kind);
    }
}
$terms = ['code'=>'full', 'label'=>'DPA', 'down_payment'=>['type'=>'member_choice','min'=>21000,'max'=>'total_payable'], 'instalments'=>['type'=>'none'], 'percent_off'=>2];
$row = fn($id, $kind, $t) => ['id'=>$id,'project_id'=>1,'kind'=>$kind,'code'=>'full','terms'=>json_encode($t),'is_active'=>1];
$legacy = $row(1,'housing',$terms);
$shared = $row(2,'plot',$terms + ['sections'=>array_keys(Plan::SECTIONS)]);
check(Plan::sectionsOf($legacy) === ['housing'], 'Legacy scope changed');
foreach(array_keys(Plan::SECTIONS) as $kind) {
    check(Plan::forSection([$legacy,$shared],$kind)[0]['id'] === 2, 'Shared plan must win over default without duplicate code');
}
$store = new SectionPlanStore(); $store->rows = [$legacy,$shared];
check($store->currentVersion(1,'full','shop')['id'] === 2, 'Checkout not resolving shared row');
$store->rows[1]['is_active']=0;
check($store->activeForProject(1,'housing') === [], 'Disabled shared plan fell back to local default');
$single = $row(3,'plot',$terms + ['sections'=>['shop']]);
check(Plan::forSection([$single],'housing') === [], 'Plan leaked into unselected section');
check(Plan::forSection([$single],'shop')[0]['id'] === 3, 'Single selected section missing');
$post=['code'=>'full','dp_type'=>'member_choice','dp_min'=>21000,'sections_present'=>1,'sections'=>['plot','housing','housing','invalid']];
$parsed=Controller::termsFromPost($shared,$post);
check($parsed['sections'] === ['plot','housing'], 'Invalid/duplicate section input accepted');
check(isset(Controller::termsFromPost($shared,['sections_present'=>1])['__error']), 'Empty scope must be rejected');
$preserved=Controller::termsFromPost($shared,['code'=>'full','dp_type'=>'member_choice','dp_min'=>21000]);
check($preserved['sections'] === array_keys(Plan::SECTIONS), 'Legacy request lost scope');
$controller=(new \ReflectionClass(Controller::class))->newInstanceWithoutConstructor();
$property=new \ReflectionProperty(Controller::class,'plans'); $property->setValue($controller,$store);
$validate=new \ReflectionMethod(Controller::class,'sectionProblem');
check($validate->invoke($controller,1,'full',['sections'=>['plot']],2) === null, 'Own shared plan rejected');
check(is_string($validate->invoke($controller,1,'full',['sections'=>['plot']],99)), 'Overlapping explicit plans accepted');
$engine=new \App\Services\PlanScheduleEngine();
$ctx=['gross'=>100000,'qty'=>100,'member_amount'=>21000,'start_date'=>'2026-11-05','tds_exempt'=>true];
check($engine->quote($terms,$ctx) === $engine->quote($terms+['sections'=>array_keys(Plan::SECTIONS)],$ctx), 'Scope altered monetary terms');
echo "Payment plan sections: legacy scope, shared resolution, disable, selection validation, conflicts and unchanged pricing passed\n";
$enabledShared = $shared;
$t = Plan::withSectionAvailability($enabledShared, json_decode($shared['terms'], true), 'shop', false);
$enabledShared['terms'] = json_encode($t);
check(!Plan::offeredInSection($enabledShared, 'shop'), 'Shop disable ignored');
check(Plan::offeredInSection($enabledShared, 'plot'), 'Shop disable affected Plots');
check(Plan::offeredInSection($enabledShared, 'housing'), 'Shop disable affected Houses');
$store->rows = [$legacy, $enabledShared];
check($store->activeForProject(1, 'shop') === [], 'Disabled shop still offered');
check(count($store->currentForSection(1, 'shop')) === 1, 'Disabled plan must remain available to re-enable');
$t = Plan::withSectionAvailability($enabledShared, $t, 'shop', true);
$enabledShared['terms'] = json_encode($t);
check(Plan::offeredInSection($enabledShared, 'shop'), 'Shop re-enable failed');
$on = Controller::termsFromPost($shared, ['share_all_present'=>1,'share_all'=>1,'view_kind'=>'housing']);
check($on['sections'] === array_keys(Plan::SECTIONS), 'All sections switch failed');
$off = Controller::termsFromPost($shared, ['share_all_present'=>1,'view_kind'=>'housing']);
check($off['sections'] === ['housing'], 'Switch off must keep only current section');
echo "All-sections switch and independent disable/re-enable checks passed\n";

}
