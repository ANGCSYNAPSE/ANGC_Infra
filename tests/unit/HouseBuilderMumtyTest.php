<?php

namespace Tests\Unit;

use App\Services\HouseBuilderService;
use CodeIgniter\Test\CIUnitTestCase;

final class HouseBuilderMumtyTest extends CIUnitTestCase
{
    public function testMumtyIsChargedOnceOnTheHighestSelectedFloor(): void
    {
        foreach ([0, 1, 2] as $upper) {
            $quote = HouseBuilderService::quote([
                'build_rate' => 100,
                'max_upper_floors' => 3,
                'items' => [['id' => 'mumty', 'name' => 'Mumty', 'charge' => 'area', 'value' => 20, 'floors' => 'top']],
            ], 0, 100, ['floors' => $upper]);
            foreach ($quote['floors'] as $f => $floor) {
                $this->assertSame($f === $upper ? ['Mumty'] : [], $floor['adds']);
                $this->assertEquals(900 + ($f === $upper ? 20 : 0), $floor['sqft']);
            }
            $this->assertEquals((900 * ($upper + 1) + 20) * 100, $quote['construction']);
        }
    }

    public function testMaterialsArePricedPerSelectedFloorAndSurviveSaving(): void
    {
        $settings = ['build_rate' => 100, 'groups' => [
            ['id' => 'material', 'name' => 'Flooring', 'options' => [
                ['id' => 'basic', 'label' => 'Basic', 'price' => 100],
                ['id' => 'marble', 'label' => 'Marble', 'price' => 300],
            ]],
        ]];
        $selection = ['floors' => 1, 'floor_options' => [
            0 => ['material' => 'basic'], 1 => ['material' => 'marble'], 2 => ['material' => 'marble'],
        ]];
        $quote = HouseBuilderService::quote($settings, 0, 100, $selection);
        $this->assertEquals(400, array_sum(array_column($quote['options'], 'price')));
        $this->assertSame('First floor', $quote['options'][1]['floor']);
        $saved = HouseBuilderService::selection($quote['selection']);
        $this->assertSame($quote['options'], HouseBuilderService::quote($settings, 0, 100, $saved)['options']);
        $selection['floors'] = 0;
        $quote = HouseBuilderService::quote($settings, 0, 100, $selection);
        $this->assertEquals(100, array_sum(array_column($quote['options'], 'price')));
        $legacy = HouseBuilderService::quote($settings, 0, 100, ['floors' => 2, 'options' => ['material' => 'marble']]);
        $this->assertEquals(300, array_sum(array_column($legacy['options'], 'price')));
    }
}
