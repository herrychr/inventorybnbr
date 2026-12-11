<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'name',
        'email',
    ];

    public function assignments(): HasMany
    {
        return $this->hasMany(AssetAssignment::class);
    }

    public function activeAssignments(): HasMany
    {
        return $this->hasMany(AssetAssignment::class)->whereNull('returned_date');
    }

    public function hasActiveAssignment(): bool
    {
        return $this->activeAssignments()->exists();
    }
}
