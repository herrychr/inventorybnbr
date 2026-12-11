<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssetMaintenance extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'reported_by',
        'service_date',
        'completion_date',
        'vendor_name',
        'issue_description',
        'action_taken',
        'cost',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'service_date' => 'date',
            'completion_date' => 'date',
            'cost' => 'decimal:2',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }
}
