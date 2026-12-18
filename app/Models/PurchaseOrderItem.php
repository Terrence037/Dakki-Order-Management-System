<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderItem extends Model
{
    protected $fillable = [
        'purchase_order_id', 'product_id', 'code_snapshot', 'name_snapshot',
        'size_snapshot', 'qty', 'wholesale_snapshot', 'discount_snapshot', 'moq_snapshot',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}