<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vendor extends Model
{
    // Vendors
    public function procurement_orders(): HasMany
    {
        return $this->hasMany(ProcurementOrder::class, 'vendor_id', 'id');
    }
}
