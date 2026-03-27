<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RequestItem extends Model
{
    protected $fillable = [
        'request_id',
        'item_id',
        'amount_required',
        'status',
        'amount_to_procure',
    ];

    // Request item
    public function request(): BelongsTo
    {
        return $this->belongsTo(Request::class, 'request_id', 'id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }

    public function procurement_orders(): HasMany
    {
        return $this->hasMany(ProcurementOrder::class, 'request_item_id', 'id');
    }
}
