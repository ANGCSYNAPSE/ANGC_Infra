<?php

namespace Tests\Unit;

use App\Services\InventoryGroupService;
use PHPUnit\Framework\TestCase;

final class InventoryGroupTest extends TestCase
{
    public function testExplicitNumbersCreateOnlyTheSelectedHouses(): void
    {
        $model = $this->getMockBuilder(\App\Models\ProjectPlotModel::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['findAll', 'defaultPhaseId', 'insertBatch'])
            ->addMethods(['select', 'where'])->getMock();
        $model->method('select')->willReturnSelf();
        $model->method('where')->willReturnSelf();
        $model->method('findAll')->willReturn([]);
        $model->method('defaultPhaseId')->willReturn(1);
        $model->expects($this->once())->method('insertBatch')->willReturnCallback(function ($rows) {
            $this->assertSame(['A-001', 'A-004', 'A-002', 'A-006', 'A-007'], array_column($rows, 'plot_no'));
            $this->assertSame(array_fill(0, 5, 100.0), array_column($rows, 'size_value'));
            $this->assertSame(array_fill(0, 5, 7), array_column($rows, 'house_type_id'));
            return 5;
        });
        $result = $model->addRun(1, ['block' => 'A', 'numbers' => InventoryGroupService::numbers('1, 4, 2, 6, 7'), 'count' => 999, 'sizes' => [100]], 7);
        $this->assertSame(['added' => 5, 'skipped' => 0], $result);
    }

    public function testRangesCountEveryNumber(): void
    {
        $this->assertSame([1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 13, 18, 19, 20, 21, 22, 23, 24, 25], InventoryGroupService::numbers('1-10,13,18,19-25'));
        $this->assertCount(11, InventoryGroupService::numbers('1 - 10, 13'));
        $this->assertCount(2000, InventoryGroupService::numbers('1-2000'));
    }

    public function testRepeatedAndInvalidNumbersAreRejected(): void
    {
        foreach (['1,4,2,6,4,7', '1,01', '0,2', '-1,2', '1.5,2', '1,abc', '', '1000000000', implode(',', range(1, 2001)), '10-1', '1-2001', '1-5,3'] as $value) {
            try {
                InventoryGroupService::numbers($value);
                $this->fail('Accepted invalid numbers');
            } catch (\InvalidArgumentException $e) {
                $this->assertNotEmpty($e->getMessage());
            }
        }
    }

    public function testExplicitNumbersCannotOverlapAnotherSizeRow(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        InventoryGroupService::validateRanges([
            ['block' => 'A', 'numbers' => [1, 4, 7]],
            ['block' => 'a', 'numbers' => [2, 4, 6]],
        ]);
    }

    public function testExplicitNumbersCannotReplaceSavedStock(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        InventoryGroupService::validateRanges([['block' => 'A', 'numbers' => [1, 4, 7]]], ['A-004']);
    }

    public function testGeneratedStockPreservesEachQuantityAndHouseType(): void
    {
        $model = $this->getMockBuilder(\App\Models\ProjectPlotModel::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['findAll', 'defaultPhaseId', 'insertBatch'])
            ->addMethods(['select', 'where'])
            ->getMock();
        $model->method('select')->willReturnSelf();
        $model->method('where')->willReturnSelf();
        $model->method('findAll')->willReturn([]);
        $model->method('defaultPhaseId')->willReturn(1);
        $saved = [];
        $model->expects($this->exactly(3))->method('insertBatch')->willReturnCallback(static function ($rows) use (&$saved) {
            $saved = array_merge($saved, $rows);
            return count($rows);
        });
        $model->addRun(1, ['block' => 'A', 'start_no' => 1, 'count' => 10, 'sizes' => [100]]);
        $model->addRun(1, ['block' => 'A', 'start_no' => 11, 'count' => 3, 'sizes' => [120]]);
        $model->addRun(1, ['block' => 'A', 'start_no' => 14, 'count' => 37, 'sizes' => [150]], 7);
        $this->assertCount(50, $saved);
        $this->assertCount(50, array_unique(array_column($saved, 'plot_no')));
        $this->assertCount(10, array_filter($saved, static fn ($r) => $r['size_value'] === 100.0));
        $this->assertCount(3, array_filter($saved, static fn ($r) => $r['size_value'] === 120.0));
        $this->assertCount(37, array_filter($saved, static fn ($r) => $r['size_value'] === 150.0 && $r['house_type_id'] === 7));
        $this->assertSame(6910.0, array_sum(array_column($saved, 'size_value')));
        $this->assertSame('A-050', $saved[49]['plot_no']);
    }

    public function testFiftyPropertiesWithUnequalSizeQuantities(): void
    {
        $runs = [
            ['block' => 'A', 'start_no' => 1, 'count' => 10, 'size' => 100],
            ['block' => 'A', 'start_no' => 11, 'count' => 3, 'size' => 120],
            ['block' => 'A', 'start_no' => 14, 'count' => 37, 'size' => 150],
        ];
        InventoryGroupService::validateRanges($runs, ['A-051']);
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('A-050');
        InventoryGroupService::validateRanges($runs, ['A-050']);
    }

    public function testAmbiguousCommaSeparatedSizesAreRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        InventoryGroupService::size('100,120,150');
    }

    public function testDecimalAreaIsPreserved(): void
    {
        $this->assertSame(120.25, InventoryGroupService::size('120.25'));
    }

    public function testInvalidAreasAreRejected(): void
    {
        foreach (['', '0', '-10', '100abc', '1.001', '1e999'] as $size) {
            try {
                InventoryGroupService::size($size);
                $this->fail('Accepted invalid area: ' . $size);
            } catch (\InvalidArgumentException $e) {
                $this->assertNotEmpty($e->getMessage());
            }
        }
    }

    public function testOverlappingGroupsFailBeforeSaving(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        InventoryGroupService::validateRanges([
            ['block' => 'A', 'start_no' => 1, 'count' => 10],
            ['block' => 'A', 'start_no' => 10, 'count' => 3],
        ]);
    }

    public function testExistingInventoryCannotBeSilentlySkipped(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        InventoryGroupService::validateRanges([['block' => 'a', 'start_no' => 1, 'count' => 10]], ['A-003']);
    }

    public function testDifferentBlocksCanReuseNumbers(): void
    {
        InventoryGroupService::validateRanges([
            ['block' => 'A', 'start_no' => 1, 'count' => 10],
            ['block' => 'B', 'start_no' => 1, 'count' => 3],
        ]);
        $this->addToAssertionCount(1);
    }
}
