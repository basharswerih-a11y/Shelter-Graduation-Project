<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NeedStatusHistory extends Model
{
    protected $fillable = [
        'need_id',
        'user_id',
        'old_status',
        'new_status',
        'note',
    ];

    public function need(): BelongsTo
    {
        return $this->belongsTo(Need::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
