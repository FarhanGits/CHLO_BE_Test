<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProcurementOrder extends Model
{
    protected $fillable = [
        'request_id',
        'request_item_id',
        'vendor_id',
        'procurement_cost'
    ];
    
    // PO
    public function request(): BelongsTo
    {
        return $this->belongsTo(Request::class, 'request_id', 'id');
    }

    public function request_item(): BelongsTo
    {
        return $this->belongsTo(RequestItem::class, 'request_item_id', 'id');
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'vendor_id', 'id');
    }
}
