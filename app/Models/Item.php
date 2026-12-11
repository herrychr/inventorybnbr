<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'item_code',
        'serial_number',
        'name',
        'category_id',
        'room_id',
        'item_type',
        'stock',
        'min_stock',
        'unit',
        'item_condition',
        'purchase_date',
        'price',
        'useful_life_months',
        'salvage_value',
        'depreciation_method',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'purchase_date' => 'date',
            'price' => 'decimal:2',
            'salvage_value' => 'decimal:2',
            'stock' => 'integer',
            'min_stock' => 'integer',
            'useful_life_months' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(AssetAssignment::class);
    }

    public function activeAssignment(): HasOne
    {
        return $this->hasOne(AssetAssignment::class)->whereNull('returned_date')->latestOfMany();
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(AssetMaintenance::class);
    }

    public function activeMaintenance(): HasOne
    {
        return $this->hasOne(AssetMaintenance::class)
            ->whereIn('status', ['pending', 'in_progress'])
            ->latestOfMany();
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class);
    }

    public function scanLogs(): HasMany
    {
        return $this->hasMany(ScanLog::class);
    }

    public function isConsumable(): bool
    {
        return $this->item_type === 'consumable';
    }

    public function isLowStock(): bool
    {
        return $this->isConsumable() && $this->stock <= $this->min_stock;
    }
}
