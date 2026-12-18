<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'code', 'name', 'category', 'brand_type', 'size', 'moq',
        'srp', 'wholesale_price', 'default_discount',
        'sf_mindanao_spx', 'sf_mindanao_jnt', 'sf_visayas_spx', 'sf_visayas_jnt', 'sf_flash',
        'image_data', 'is_active',
    ];

    public function orderItems()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function getNetPriceAttribute(): float
    {
        return round((float) $this->wholesale_price * (1 - ((float) $this->default_discount / 100)), 2);
    }
}