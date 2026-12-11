<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemCodeSequence;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class ItemCodeGenerator
{
    /**
     * Generate an immutable item code in the format {CATEGORY_CODE}-{YEAR}-{SEQUENCE}.
     *
     * The sequence row is locked inside a transaction so concurrent inserts for the
     * same category and year cannot produce duplicate codes.
     */
    public function generate(Category $category, ?CarbonInterface $date = null): string
    {
        $year = (int) ($date ?? now())->year;
        $code = strtoupper($category->code);

        return DB::transaction(function () use ($category, $year, $code) {
            $sequence = ItemCodeSequence::query()
                ->where('category_id', $category->id)
                ->where('year', $year)
                ->lockForUpdate()
                ->first();

            if ($sequence === null) {
                // Seed the counter from codes that already exist (imports / legacy data).
                $base = $this->highestExistingSequence($category, $year);

                ItemCodeSequence::insertOrIgnore([
                    'category_id' => $category->id,
                    'year' => $year,
                    'last_sequence' => $base,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $sequence = ItemCodeSequence::query()
                    ->where('category_id', $category->id)
                    ->where('year', $year)
                    ->lockForUpdate()
                    ->firstOrFail();
            }

            $sequence->last_sequence++;
            $sequence->save();

            return sprintf('%s-%d-%04d', $code, $year, $sequence->last_sequence);
        });
    }

    protected function highestExistingSequence(Category $category, int $year): int
    {
        $prefix = strtoupper($category->code).'-'.$year.'-';

        $codes = Item::withTrashed()
            ->where('item_code', 'like', $prefix.'%')
            ->pluck('item_code');

        $highest = 0;

        foreach ($codes as $itemCode) {
            if (preg_match('/-(\d+)$/', $itemCode, $matches)) {
                $highest = max($highest, (int) $matches[1]);
            }
        }

        return $highest;
    }
}
