<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Family extends Model
{
    protected $fillable = [
        'user_id',
        'facility_id',
        'name',
        'head_name',
        'national_id',
        'phone',
        'address',
        'status',
    ];

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function individuals(): HasMany
    {
        return $this->hasMany(Individual::class);
    }

    public function arrivals(): HasMany
    {
        return $this->hasMany(Arrival::class);
    }

    /**
     * آخر حركة وصول أو مغادرة مسجلة للأسرة.
     */
    public function latestArrival(): HasOne
    {
        return $this->hasOne(Arrival::class)->latestOfMany('occurred_at');
    }

    public function needs(): HasMany
    {
        return $this->hasMany(Need::class);
    }
}
