<?php

namespace App\Services;

use App\Models\Item;
use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Official straight-line depreciation calculation (Fase 4).
 *
 * The formula follows SPEC.md:
 *   monthly       = (price - salvage_value) / useful_life_months
 *   elapsed       = min(max(0, diff_in_months(purchase_date, as_of)), useful_life_months)
 *   accumulated   = monthly * elapsed
 *   book_value    = max(price - accumulated, salvage_value)
 *
 * Only fixed assets using the straight_line method with a positive useful life
 * are depreciated; every other item returns null for the depreciation fields.
 */
class DepreciationService
{
    public const METHOD_STRAIGHT_LINE = 'straight_line';

    /**
     * Calculate the depreciation state of an item at a point in time.
     *
     * @return array{
     *     is_depreciable: bool,
     *     monthly_depreciation: float|null,
     *     accumulated_depreciation: float|null,
     *     book_value: float|null,
     *     elapsed_months: int|null,
     *     remaining_months: int|null,
     *     depreciation_percent: float|null,
     *     is_fully_depreciated: bool
     * }
     */
    public function calculate(Item $item, CarbonInterface|string|null $asOf = null): array
    {
        $asOf = match (true) {
            $asOf instanceof CarbonInterface => Carbon::instance($asOf),
            is_string($asOf) && $asOf !== '' => Carbon::parse($asOf),
            default => Carbon::now(),
        };

        $price = round((float) $item->price, 2);
        $salvage = round((float) $item->salvage_value, 2);
        $life = (int) $item->useful_life_months;

        $isDepreciable = $item->item_type === 'asset'
            && $item->depreciation_method === self::METHOD_STRAIGHT_LINE
            && $life > 0;

        if (! $isDepreciable) {
            return [
                'is_depreciable' => false,
                'monthly_depreciation' => null,
                'accumulated_depreciation' => null,
                'book_value' => null,
                'elapsed_months' => null,
                'remaining_months' => null,
                'depreciation_percent' => null,
                'is_fully_depreciated' => false,
            ];
        }

        $depreciableBase = max($price - $salvage, 0);
        $monthlyDepreciation = round($depreciableBase / $life, 2);
        $purchaseDate = $item->purchase_date;

        $rawElapsedMonths = $purchaseDate instanceof CarbonInterface
            ? $purchaseDate->copy()->startOfDay()->diffInMonths($asOf->copy()->startOfDay(), false)
            : 0;

        $elapsedMonths = (int) max(0, min(floor((float) $rawElapsedMonths), $life));
        $accumulatedDepreciation = round($monthlyDepreciation * $elapsedMonths, 2);
        $bookValue = round(max($price - $accumulatedDepreciation, $salvage), 2);

        $depreciationPercent = $price > $salvage
            ? round(min(100, max(0, ($accumulatedDepreciation / ($price - $salvage)) * 100)), 1)
            : 100.0;

        $remainingMonths = max($life - $elapsedMonths, 0);
        $isFullyDepreciated = $depreciableBase <= 0 || $elapsedMonths >= $life;

        return [
            'is_depreciable' => true,
            'monthly_depreciation' => $monthlyDepreciation,
            'accumulated_depreciation' => $accumulatedDepreciation,
            'book_value' => $bookValue,
            'elapsed_months' => $elapsedMonths,
            'remaining_months' => $remainingMonths,
            'depreciation_percent' => $depreciationPercent,
            'is_fully_depreciated' => $isFullyDepreciated,
        ];
    }

    public function monthlyDepreciation(Item $item): ?float
    {
        return $this->calculate($item)['monthly_depreciation'];
    }

    public function bookValue(Item $item, CarbonInterface|string|null $asOf = null): ?float
    {
        return $this->calculate($item, $asOf)['book_value'];
    }
}
