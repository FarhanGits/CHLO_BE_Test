<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Stock extends Model
{
    protected $fillable = [
        'item_id',
        'total_stocks'
    ];

    // Stocks
    public function items(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id', 'id');
    }
}
