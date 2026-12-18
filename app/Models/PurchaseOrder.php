<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = [
        'po_number', 'po_control_no', 'jo_number', 'jo_date', 'date_shipped',
        'order_date', 'dealer_id', 'dealer_name_snapshot',
        'city', 'region', 'courier', 'remarks', 'bank_name', 'cheque_no', 'due_date',
        'shipping_fee', 'rebate_deduction', 'served_net', 'is_cancelled',
    ];

    protected $casts = [
        'order_date' => 'date',
        'jo_date' => 'date',
        'date_shipped' => 'date',
        'due_date' => 'date',
        'is_cancelled' => 'boolean',
    ];

    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function getDisplayControlNoAttribute(): string
    {
        if ($this->po_control_no) return $this->po_control_no;
        return $this->city ? strtoupper($this->city) . ' - ' . $this->po_number : $this->po_number;
    }

    public function getTotalQtyAttribute(): int
    {
        return (int) $this->items->sum('qty');
    }

    public function getGrossAmountAttribute(): float
    {
        return round($this->items->sum(fn($i) => $i->qty * $i->wholesale_snapshot), 2);
    }

    public function getNetAmountAttribute(): float
    {
        return round($this->items->sum(fn($i) => $i->qty * $i->wholesale_snapshot * (1 - $i->discount_snapshot / 100)), 2);
    }

    public function getHouseNetAttribute(): float
    {
        return round($this->items->where('brand_type_snapshot', '!=', 'outside')
            ->sum(fn($i) => $i->qty * $i->wholesale_snapshot * (1 - $i->discount_snapshot / 100)), 2);
    }

    public function getOutsideNetAttribute(): float
    {
        return round($this->items->where('brand_type_snapshot', 'outside')
            ->sum(fn($i) => $i->qty * $i->wholesale_snapshot * (1 - $i->discount_snapshot / 100)), 2);
    }

    public function getHouseQtyAttribute(): int
    {
        return (int) $this->items->where('brand_type_snapshot', '!=', 'outside')->sum('qty');
    }

    public function getOutsideQtyAttribute(): int
    {
        return (int) $this->items->where('brand_type_snapshot', 'outside')->sum('qty');
    }

    public function getUnservedNetAttribute(): float
    {
        if ($this->is_cancelled) return 0;
        return max(0, round($this->net_amount - (float) $this->served_net, 2));
    }

    public function getStatusAttribute(): string
    {
        if ($this->is_cancelled) return 'Cancelled';
        if ($this->net_amount > 0 && $this->served_net >= $this->net_amount - 0.05) return 'Served';
        if ($this->served_net > 0) return 'Partial';
        return 'Unserved';
    }
}