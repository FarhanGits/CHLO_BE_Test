<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Request extends Model
{
    protected $fillable = [
        'user_id',
        'request_name',
        'request_note',
        'request_status'
    ];

    // Request
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function request_items(): HasMany
    {
        return $this->hasMany(RequestItem::class, 'request_id', 'id');
    }

    public function procurement_orders(): HasMany
    {
        return $this->hasMany(ProcurementOrder::class, 'request_id', 'id');
    }

    public function approval(): HasOne
    {
        return $this->hasOne(Approval::class, 'request_id', 'id');
    }

    public function status_histories(): HasMany
    {
        return $this->hasMany(StatusHistory::class, 'request_id', 'id');
    }
}
