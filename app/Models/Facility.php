<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facility extends Model
{
    protected $fillable = [
        'name',
        'address',
        'type',
        'capacity',
        'status',
    ];

    public function families(): HasMany
    {
        return $this->hasMany(Family::class);
    }
}
