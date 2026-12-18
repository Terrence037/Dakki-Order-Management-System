<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderItem extends Model
{
    protected $fillable = [
        'purchase_order_id', 'product_id', 'code_snapshot', 'name_snapshot',
        'size_snapshot', 'brand_type_snapshot', 'qty', 'wholesale_snapshot',
        'discount_snapshot', 'moq_snapshot',
    ];

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function getLineNetAttribute(): float
    {
        return round($this->qty * $this->wholesale_snapshot * (1 - $this->discount_snapshot / 100), 2);
    }
}