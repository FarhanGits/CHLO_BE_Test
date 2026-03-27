<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Item extends Model
{
    // Items
    public function request_items(): HasMany
    {
        return $this->hasMany(RequestItem::class, 'item_id', 'id');
    }

    public function stock(): HasOne
    {
        return $this->hasOne(Stock::class, 'item_id', 'id');
    }
}
