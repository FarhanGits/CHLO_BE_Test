<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StatusHistory extends Model
{
    protected $fillable = [
        'user_id',
        'request_id',
        'status',
    ];

    // SH
    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function requests(): BelongsTo
    {
        return $this->belongsTo(Request::class, 'request_id', 'id');
    }
}
