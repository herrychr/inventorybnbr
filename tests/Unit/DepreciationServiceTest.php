<?php

namespace Tests\Unit;

use App\Models\Item;
use App\Services\DepreciationService;
use Tests\TestCase;

class DepreciationServiceTest extends TestCase
{
    protected function item(array $attributes = []): Item
    {
        return new Item(array_merge([
            'item_code' => 'TST-2025-0001',
            'name' => 'Aset Uji',
            'item_type' => 'asset',
            'price' => 24_000_000,
            'salvage_value' => 4_000_000,
            'useful_life_months' => 48,
            'depreciation_method' => 'straight_line',
            'purchase_date' => '2025-03-15',
        ], $attributes));
    }

    public function test_it_calculates_straight_line_depreciation_at_a_given_date(): void
    {
        $result = (new DepreciationService)->calculate($this->item(), '2026-03-15');

        $this->assertTrue($result['is_depreciable']);
        $this->assertEqualsWithDelta(416_666.67, $result['monthly_depreciation'], 0.01);
        $this->assertSame(12, $result['elapsed_months']);
        $this->assertSame(36, $result['remaining_months']);
        $this->assertEqualsWithDelta(5_000_000.04, $result['accumulated_depreciation'], 0.01);
        $this->assertEqualsWithDelta(18_999_999.96, $result['book_value'], 0.01);
        $this->assertEqualsWithDelta(25.0, $result['depreciation_percent'], 0.1);
        $this->assertFalse($result['is_fully_depreciated']);
    }

    public function test_depreciation_is_capped_at_the_useful_life_and_salvage_value(): void
    {
        $result = (new DepreciationService)->calculate(
            $this->item(['purchase_date' => '2020-01-01']),
            '2026-01-01',
        );

        $this->assertSame(48, $result['elapsed_months']);
        $this->assertSame(0, $result['remaining_months']);
        $this->assertEqualsWithDelta(4_000_000, $result['book_value'], 0.01);
        $this->assertEqualsWithDelta(100.0, $result['depreciation_percent'], 0.01);
        $this->assertTrue($result['is_fully_depreciated']);
    }

    public function test_a_future_purchase_date_has_zero_elapsed_months(): void
    {
        $result = (new DepreciationService)->calculate(
            $this->item(['purchase_date' => '2026-06-01']),
            '2026-03-01',
        );

        $this->assertSame(0, $result['elapsed_months']);
        $this->assertEqualsWithDelta(24_000_000, $result['book_value'], 0.01);
        $this->assertSame(48, $result['remaining_months']);
        $this->assertFalse($result['is_fully_depreciated']);
    }

    public function test_non_straight_line_and_consumable_items_are_not_depreciated(): void
    {
        $service = new DepreciationService;

        foreach ([
            $this->item(['depreciation_method' => 'none']),
            $this->item(['item_type' => 'consumable']),
            $this->item(['useful_life_months' => 0]),
        ] as $item) {
            $result = $service->calculate($item);

            $this->assertFalse($result['is_depreciable']);
            $this->assertNull($result['monthly_depreciation']);
            $this->assertNull($result['accumulated_depreciation']);
            $this->assertNull($result['book_value']);
            $this->assertNull($result['elapsed_months']);
            $this->assertNull($result['depreciation_percent']);
        }
    }

    public function test_missing_purchase_date_only_depreciates_after_acquisition(): void
    {
        $result = (new DepreciationService)->calculate(
            $this->item(['purchase_date' => null]),
            '2026-03-15',
        );

        $this->assertSame(0, $result['elapsed_months']);
        $this->assertEqualsWithDelta(24_000_000, $result['book_value'], 0.01);
    }
}
