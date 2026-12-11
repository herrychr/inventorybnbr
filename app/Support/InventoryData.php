<?php

namespace App\Support;

use App\Models\AssetAssignment;
use App\Models\AssetMaintenance;
use App\Models\Category;
use App\Models\Employee;
use App\Models\InventoryTransaction;
use App\Models\Item;
use App\Models\Location;
use App\Models\Room;
use App\Models\ScanLog;
use App\Models\User;
use App\Services\DepreciationService;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/**
 * Database-backed replacement for the Fase 1 MockData helper.
 *
 * It returns the same plain array shapes the existing Blade views consume so the
 * Fase 1 UI can stay untouched while the data now comes from MySQL.
 */
class InventoryData
{
    public static function locations(): array
    {
        return Location::query()
            ->orderBy('id')
            ->get()
            ->map(fn (Location $location) => [
                'id' => $location->id,
                'name' => $location->name,
                'address' => $location->address,
            ])
            ->all();
    }

    public static function rooms(): array
    {
        return Room::query()
            ->orderBy('id')
            ->get()
            ->map(fn (Room $room) => [
                'id' => $room->id,
                'location_id' => $room->location_id,
                'room_code' => $room->room_code,
                'name' => $room->name,
                'floor' => $room->floor,
                'description' => $room->description,
            ])
            ->all();
    }

    public static function categories(): array
    {
        return Category::query()
            ->orderBy('id')
            ->get()
            ->map(fn (Category $category) => [
                'id' => $category->id,
                'code' => $category->code,
                'name' => $category->name,
                'description' => $category->description,
            ])
            ->all();
    }

    public static function itemQuery(array $filters = []): Builder
    {
        $query = Item::query()->with([
            'category:id,code,name',
            'room:id,location_id,room_code,name,floor',
            'room.location:id,name',
            'activeAssignment.employee:id,name,email',
            'activeMaintenance:id,item_id,status,service_date',
        ]);

        $search = trim((string) ($filters['q'] ?? ''));

        if ($search !== '') {
            $like = '%'.$search.'%';

            $query->where(function (Builder $query) use ($like) {
                $query->where('name', 'like', $like)
                    ->orWhere('item_code', 'like', $like)
                    ->orWhere('serial_number', 'like', $like)
                    ->orWhereHas('category', fn (Builder $query) => $query->where('name', 'like', $like))
                    ->orWhereHas('room', fn (Builder $query) => $query->where('name', 'like', $like));
            });
        }

        $lowStockOnly = ! empty($filters['low_stock']);

        foreach ([
            'category' => 'category_id',
            'room' => 'room_id',
            'type' => 'item_type',
            'condition' => 'item_condition',
        ] as $filterKey => $column) {
            // Low-stock mode always targets consumables, so ignore a conflicting type filter.
            if ($filterKey === 'type' && $lowStockOnly) {
                continue;
            }

            $value = $filters[$filterKey] ?? null;

            if ($value !== null && $value !== '') {
                $query->where($column, $value);
            }
        }

        if ($lowStockOnly) {
            $query->where('item_type', 'consumable')
                ->whereColumn('stock', '<=', 'min_stock');
        }

        return $query->orderBy('id');
    }

    public static function items(): array
    {
        return self::enrichMany(self::itemQuery()->get());
    }

    public static function paginateItems(array $filters = [], int $perPage = 9): LengthAwarePaginator
    {
        return self::itemQuery($filters)
            ->paginate($perPage)
            ->withQueryString()
            ->through(fn (Item $item) => self::enrich($item));
    }

    public static function filterItems(array $filters = []): array
    {
        return self::enrichMany(self::itemQuery($filters)->get());
    }

    public static function item(string $itemCode): ?array
    {
        $item = self::itemQuery()
            ->whereRaw('LOWER(item_code) = ?', [mb_strtolower($itemCode)])
            ->first();

        return $item ? self::enrich($item) : null;
    }

    protected static function enrichMany(iterable $items): array
    {
        $rows = [];

        foreach ($items as $item) {
            $rows[] = self::enrich($item);
        }

        return $rows;
    }

    protected static function enrich(Item $item): array
    {
        $category = $item->category;
        $room = $item->room;
        $location = $room?->location;
        $assignment = $item->activeAssignment;
        $holder = $assignment?->employee;
        $service = $item->activeMaintenance;

        $price = (float) $item->price;
        $salvage = (float) $item->salvage_value;
        $life = (int) $item->useful_life_months;

        $depreciation = app(DepreciationService::class)->calculate($item);

        $isConsumable = $item->item_type === 'consumable';

        return [
            'id' => $item->id,
            'item_code' => $item->item_code,
            'serial_number' => $item->serial_number,
            'name' => $item->name,
            'category_id' => $item->category_id,
            'room_id' => $item->room_id,
            'item_type' => $item->item_type,
            'stock' => (int) $item->stock,
            'min_stock' => (int) $item->min_stock,
            'unit' => $item->unit,
            'item_condition' => $item->item_condition,
            'purchase_date' => $item->purchase_date?->toDateString(),
            'price' => $price,
            'useful_life_months' => $life,
            'salvage_value' => $salvage,
            'depreciation_method' => $item->depreciation_method,
            'notes' => $item->notes,
            'category_code' => $category->code ?? 'UNK',
            'category_name' => $category->name ?? 'Tanpa Kategori',
            'room_name' => $room->name ?? 'Belum ditempatkan',
            'room_code' => $room->room_code ?? null,
            'location_name' => $location->name ?? 'Belum ditempatkan',
            'floor' => $room->floor ?? null,
            'location_id' => $room->location_id ?? null,
            'holder_id' => $holder->id ?? null,
            'holder_name' => $holder->name ?? null,
            'holder_email' => $holder->email ?? null,
            'assigned_since' => $assignment?->assigned_date?->toDateString(),
            'service_status' => $service->status ?? null,
            'in_service' => $service !== null,
            'monthly_depreciation' => $depreciation['monthly_depreciation'],
            'book_value' => $depreciation['book_value'],
            'elapsed_months' => $depreciation['elapsed_months'],
            'depreciation_percent' => $depreciation['depreciation_percent'],
            'accumulated_depreciation' => $depreciation['accumulated_depreciation'],
            'remaining_life_months' => $depreciation['remaining_months'],
            'is_fully_depreciated' => $depreciation['is_fully_depreciated'],
            'is_low_stock' => $isConsumable && $item->stock <= $item->min_stock,
            'scan_url' => route('items.scan', ['item_code' => $item->item_code]),
        ];
    }

    public static function assignments(?int $itemId = null): array
    {
        $assignments = AssetAssignment::query()
            ->with(['item:id,item_code,name', 'employee:id,name,email'])
            ->when($itemId !== null, fn (Builder $query) => $query->where('item_id', $itemId))
            ->orderByDesc('assigned_date')
            ->orderByDesc('id')
            ->get()
            ->map(fn (AssetAssignment $assignment) => [
                'id' => $assignment->id,
                'item_id' => $assignment->item_id,
                'employee_id' => $assignment->employee_id,
                'assigned_date' => $assignment->assigned_date?->toDateString(),
                'returned_date' => $assignment->returned_date?->toDateString(),
                'condition_on_assign' => $assignment->condition_on_assign,
                'condition_on_return' => $assignment->condition_on_return,
                'notes' => $assignment->notes,
                'item_code' => $assignment->item?->item_code ?? '-',
                'item_name' => $assignment->item?->name ?? '-',
                'employee_name' => $assignment->employee?->name ?? '-',
                'employee_email' => $assignment->employee?->email ?? '-',
                'is_active' => $assignment->returned_date === null,
            ])
            ->all();

        return $assignments;
    }

    /**
     * All employees for the assignment picker.
     */
    public static function employees(): array
    {
        return Employee::query()
            ->orderBy('name')
            ->get()
            ->map(fn (Employee $employee) => [
                'id' => $employee->id,
                'name' => $employee->name,
                'email' => $employee->email,
            ])
            ->all();
    }

    /**
     * Employee directory with active assignment counts for the Karyawan page.
     */
    public static function employeesWithCounts(?string $search = null): array
    {
        $search = trim((string) $search);

        return Employee::query()
            ->when($search !== '', function (Builder $query) use ($search) {
                $like = '%'.$search.'%';

                $query->where(function (Builder $query) use ($like) {
                    $query->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like);
                });
            })
            ->with(['assignments' => fn ($query) => $query
                ->whereNull('returned_date')
                ->with('item:id,item_code,name')])
            ->withCount('assignments')
            ->orderBy('name')
            ->get()
            ->map(function (Employee $employee) {
                $activeAssignments = $employee->assignments;

                return [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'email' => $employee->email,
                    'assignment_count' => $employee->assignments_count,
                    'assigned_count' => $activeAssignments->count(),
                    'assigned_items' => $activeAssignments
                        ->map(fn (AssetAssignment $assignment) => [
                            'item_code' => $assignment->item?->item_code ?? '-',
                            'item_name' => $assignment->item?->name ?? '-',
                        ])
                        ->values()
                        ->all(),
                ];
            })
            ->all();
    }

    public static function maintenances(?int $itemId = null): array
    {
        return AssetMaintenance::query()
            ->with(['item:id,item_code,name,item_condition,room_id', 'item.room:id,name', 'reporter:id,name'])
            ->when($itemId !== null, fn (Builder $query) => $query->where('item_id', $itemId))
            ->orderByDesc('service_date')
            ->orderByDesc('id')
            ->get()
            ->map(fn (AssetMaintenance $maintenance) => [
                'id' => $maintenance->id,
                'item_id' => $maintenance->item_id,
                'reported_by' => $maintenance->reported_by,
                'service_date' => $maintenance->service_date?->toDateString(),
                'completion_date' => $maintenance->completion_date?->toDateString(),
                'vendor_name' => $maintenance->vendor_name,
                'issue_description' => $maintenance->issue_description,
                'action_taken' => $maintenance->action_taken,
                'cost' => (float) $maintenance->cost,
                'status' => $maintenance->status,
                'item_code' => $maintenance->item?->item_code ?? '-',
                'item_name' => $maintenance->item?->name ?? '-',
                'item_condition' => $maintenance->item?->item_condition,
                'room_name' => $maintenance->item?->room?->name ?? 'Belum ditempatkan',
                'reporter_name' => $maintenance->reporter?->name ?? '-',
                'status_label' => maintenance_status_label($maintenance->status),
            ])
            ->all();
    }

    public static function transactions(?int $itemId = null, ?int $limit = null): array
    {
        $query = self::transactionQuery()
            ->when($itemId !== null, fn (Builder $query) => $query->where('item_id', $itemId));

        if ($limit !== null) {
            $query->limit($limit);
        }

        return $query->get()
            ->map(fn (InventoryTransaction $transaction) => self::transactionRow($transaction))
            ->all();
    }

    public static function paginateTransactions(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = self::transactionQuery();

        $type = $filters['type'] ?? null;

        if ($type !== null && in_array($type, ['IN', 'OUT', 'TRANSFER', 'ADJUSTMENT'], true)) {
            $query->where('transaction_type', $type);
        }

        $room = $filters['room'] ?? null;

        if ($room !== null && $room !== '') {
            $query->where(function (Builder $query) use ($room) {
                $query->where('from_room_id', $room)->orWhere('to_room_id', $room);
            });
        }

        $search = trim((string) ($filters['q'] ?? ''));

        if ($search !== '') {
            $like = '%'.$search.'%';

            $query->where(function (Builder $query) use ($like) {
                $query->where('notes', 'like', $like)
                    ->orWhereHas('item', fn (Builder $query) => $query
                        ->where('name', 'like', $like)
                        ->orWhere('item_code', 'like', $like));
            });
        }

        return $query
            ->paginate($perPage)
            ->withQueryString()
            ->through(fn (InventoryTransaction $transaction) => self::transactionRow($transaction));
    }

    protected static function transactionQuery(): Builder
    {
        return InventoryTransaction::query()
            ->with([
                'item:id,item_code,name',
                'fromRoom:id,name',
                'toRoom:id,name',
                'user:id,name',
            ])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');
    }

    protected static function transactionRow(InventoryTransaction $transaction): array
    {
        return [
            'id' => $transaction->id,
            'item_id' => $transaction->item_id,
            'user_id' => $transaction->user_id,
            'from_room_id' => $transaction->from_room_id,
            'to_room_id' => $transaction->to_room_id,
            'transaction_type' => $transaction->transaction_type,
            'quantity' => (int) $transaction->quantity,
            'notes' => $transaction->notes,
            'transaction_date' => $transaction->transaction_date?->toDateTimeString(),            'item_code' => $transaction->item?->item_code ?? '-',
            'item_name' => $transaction->item?->name ?? '-',
            'item_route' => $transaction->item
                ? route('items.show', ['item_code' => $transaction->item->item_code])
                : null,
            'from_room_name' => $transaction->fromRoom?->name,
            'to_room_name' => $transaction->toRoom?->name,
            'user_name' => $transaction->user?->name ?? 'Sistem',
            'type_label' => transaction_type_label($transaction->transaction_type),
        ];
    }

    public static function dashboard(): array
    {
        $items = self::items();
        $assets = collect($items)->where('item_type', 'asset');
        $consumables = collect($items)->where('item_type', 'consumable');
        $lowStock = $consumables
            ->filter(fn (array $item) => $item['is_low_stock'])
            ->sortBy('stock')
            ->values()
            ->all();
        $maintenances = self::maintenances();
        $activeServices = collect($maintenances)
            ->whereIn('status', ['pending', 'in_progress'])
            ->sortBy('service_date')
            ->values()
            ->all();
        $activeAssignments = collect(self::assignments())
            ->where('is_active', true)
            ->values()
            ->all();

        $conditionCounts = [];
        $assetTotal = max($assets->count(), 1);

        foreach (['baik', 'rusak_ringan', 'rusak_berat', 'hilang'] as $condition) {
            $count = $assets->where('item_condition', $condition)->count();
            $conditionCounts[] = [
                'key' => $condition,
                'label' => condition_label($condition),
                'count' => $count,
                'percent' => round(($count / $assetTotal) * 100, 1),
            ];
        }

        $categoryBreakdown = collect(self::categories())
            ->map(function (array $category) use ($assets) {
                $categoryAssets = $assets->where('category_id', $category['id']);

                return [
                    'id' => $category['id'],
                    'code' => $category['code'],
                    'name' => $category['name'],
                    'count' => $categoryAssets->count(),
                    'book_value' => (float) $categoryAssets->sum('book_value'),
                ];
            })
            ->sortByDesc('count')
            ->values()
            ->all();

        return [
            'stats' => [
                'total_assets' => $assets->count(),
                'total_items' => count($items),
                'consumable_stock' => (int) $consumables->sum('stock'),
                'consumable_types' => $consumables->count(),
                'low_stock' => count($lowStock),
                'in_service' => count($activeServices),
                'book_value' => (float) $assets->sum('book_value'),
                'assigned' => count($activeAssignments),
            ],
            'lowStock' => $lowStock,
            'activeServices' => $activeServices,
            'recentTransactions' => self::transactions(null, 6),
            'conditionCounts' => $conditionCounts,
            'categoryBreakdown' => $categoryBreakdown,
            'categoryMax' => max(array_column($categoryBreakdown, 'count') ?: [1]),
            'activeAssignments' => $activeAssignments,
        ];
    }

    public static function locationsWithCounts(): array
    {
        return Location::query()
            ->withCount('rooms')
            ->withCount(['items as item_count'])
            ->withCount(['items as asset_count' => fn (Builder $query) => $query->where('item_type', 'asset')])
            ->orderBy('id')
            ->get()
            ->map(fn (Location $location) => [
                'id' => $location->id,
                'name' => $location->name,
                'address' => $location->address,
                'room_count' => $location->rooms_count,
                'item_count' => $location->item_count,
                'asset_count' => $location->asset_count,
            ])
            ->all();
    }

    public static function roomsWithCounts(?int $locationId = null): array
    {
        return Room::query()
            ->with('location:id,name')
            ->withCount('items')
            ->withCount(['items as asset_count' => fn (Builder $query) => $query->where('item_type', 'asset')])
            ->when($locationId !== null, fn (Builder $query) => $query->where('location_id', $locationId))
            ->orderBy('id')
            ->get()
            ->map(fn (Room $room) => [
                'id' => $room->id,
                'location_id' => $room->location_id,
                'room_code' => $room->room_code,
                'name' => $room->name,
                'floor' => $room->floor,
                'description' => $room->description,
                'location_name' => $room->location?->name ?? '-',
                'item_count' => $room->items_count,
                'asset_count' => $room->asset_count,
            ])
            ->all();
    }

    public static function categoriesWithCounts(): array
    {
        $items = self::items();

        return Category::query()
            ->withCount('items')
            ->withCount(['items as asset_count' => fn (Builder $query) => $query->where('item_type', 'asset')])
            ->withCount(['items as consumable_count' => fn (Builder $query) => $query->where('item_type', 'consumable')])
            ->orderBy('id')
            ->get()
            ->map(function (Category $category) use ($items) {
                $categoryItems = collect($items)->where('category_id', $category->id);

                return [
                    'id' => $category->id,
                    'code' => $category->code,
                    'name' => $category->name,
                    'description' => $category->description,
                    'item_count' => $category->items_count,
                    'asset_count' => $category->asset_count,
                    'consumable_count' => $category->consumable_count,
                    'book_value' => (float) $categoryItems->sum('book_value'),
                ];
            })
            ->all();
    }

    public static function activeUsers(): array
    {
        return User::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'department' => $user->department,
                'role' => $user->role,
            ])
            ->all();
    }

    public static function labelItems(): array
    {
        return array_map(fn (array $item) => [
            'id' => $item['id'],
            'code' => $item['item_code'],
            'name' => $item['name'],
            'room' => $item['room_name'],
            'category' => $item['category_name'],
            'type' => $item['item_type'],
            'condition' => $item['item_condition'],
            'qr' => LabelCode::qrDataUri($item['scan_url'], 220),
            'barcode' => LabelCode::barcodeDataUri($item['item_code']),
        ], self::items());
    }

    public static function consumables(): array
    {
        return array_values(array_filter(
            self::items(),
            fn (array $item) => $item['item_type'] === 'consumable',
        ));
    }

    /**
     * Consumables whose stock has reached or dropped below min_stock.
     */
    public static function lowStockItems(): array
    {
        return self::enrichMany(
            self::itemQuery(['low_stock' => 1])
                ->orderBy('stock')
                ->get()
        );
    }

    public static function lowStockCount(): int
    {
        return Item::query()
            ->where('item_type', 'consumable')
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();
    }

    /**
     * Complete TRANSFER history for the room mutation report and its exports.
     */
    public static function mutationReport(array $filters = []): array
    {
        $query = self::transactionQuery()->where('transaction_type', 'TRANSFER');

        $from = $filters['date_from'] ?? null;
        $to = $filters['date_to'] ?? null;

        if (is_string($from) && $from !== '') {
            $query->whereDate('transaction_date', '>=', $from);
        }

        if (is_string($to) && $to !== '') {
            $query->whereDate('transaction_date', '<=', $to);
        }

        $room = $filters['room'] ?? null;

        if ($room !== null && $room !== '') {
            $query->where(function (Builder $query) use ($room) {
                $query->where('from_room_id', $room)->orWhere('to_room_id', $room);
            });
        }

        $search = trim((string) ($filters['q'] ?? ''));

        if ($search !== '') {
            $like = '%'.$search.'%';

            $query->where(function (Builder $query) use ($like) {
                $query->where('notes', 'like', $like)
                    ->orWhereHas('item', fn (Builder $query) => $query
                        ->where('name', 'like', $like)
                        ->orWhere('item_code', 'like', $like));
            });
        }

        return $query->get()
            ->map(fn (InventoryTransaction $transaction) => self::transactionRow($transaction))
            ->all();
    }

    public static function recentScans(?int $userId = null, int $limit = 5): array
    {
        return ScanLog::query()
            ->with(['item:id,item_code,name,room_id', 'item.room:id,name'])
            ->when($userId !== null, fn (Builder $query) => $query->where('user_id', $userId))
            ->orderByDesc('scanned_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->map(fn (ScanLog $log) => [
                'id' => $log->id,
                'code' => $log->item?->item_code ?? '-',
                'name' => $log->item?->name ?? '-',
                'room' => $log->item?->room?->name ?? 'Belum ditempatkan',
                'scanned_at' => $log->scanned_at?->toDateTimeString(),
                'url' => $log->item
                    ? route('items.show', ['item_code' => $log->item->item_code])
                    : null,
            ])
            ->all();
    }

    public static function scanSamples(): array
    {
        return array_map(fn (array $item) => [
            'code' => $item['item_code'],
            'name' => $item['name'],
            'room' => $item['room_name'],
            'type' => $item['item_type'],
            'url' => $item['scan_url'],
        ], self::items());
    }
}
