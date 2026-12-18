<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $fillable = [
        'po_number', 'po_control_no', 'jo_number', 'jo_date', 'date_shipped',
        'order_date', 'dealer_id', 'dealer_name_snapshot', 'dealer_address',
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
        return 'DAVAO - ' . $this->po_number;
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

    public function getComputedSfAttribute(): float
    {
        if ((float) $this->shipping_fee > 0) {
            return round((float) $this->shipping_fee, 2);
        }
        $total = 0.0;
        foreach ($this->items as $item) {
            if (!$item->product) continue;
            $moq = max(1, (int) ($item->moq_snapshot ?: $item->product->moq ?: 1));
            $rate = 0;
            if ($this->courier === 'SPX') {
                $rate = $this->region === 'visayas'
                    ? ((float) $item->product->sf_visayas_spx ?: (float) $item->product->sf_mindanao_spx)
                    : (float) $item->product->sf_mindanao_spx;
            } elseif ($this->courier === 'J&T') {
                $rate = $this->region === 'visayas'
                    ? ((float) $item->product->sf_visayas_jnt ?: (float) $item->product->sf_mindanao_jnt)
                    : (float) $item->product->sf_mindanao_jnt;
            } elseif ($this->courier === 'FLASH') {
                $rate = (float) $item->product->sf_flash;
            }
            $total += ($item->qty / $moq) * $rate;
        }
        return round($total, 2);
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