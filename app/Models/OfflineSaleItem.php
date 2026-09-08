<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class OfflineSaleItem extends Model
{
    use HasUuids;

    protected $fillable = [
        'offline_sale_id',
        'product_id',
        'price',
        'discount_percent',
        'qty',
    ];

    protected $casts = [
        'price' => 'integer',
        'discount_percent' => 'decimal:2',
        'qty' => 'integer',
        'subtotal' => 'integer',
    ];

    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedSubtotalAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    public function getDiscountAmountAttribute()
    {
        return $this->price * ($this->discount_percent / 100);
    }

    public function getFormattedDiscountAmountAttribute()
    {
        return 'Rp ' . number_format($this->discount_amount, 0, ',', '.');
    }

    public function offlineSale()
    {
        return $this->belongsTo(OfflineSale::class, 'offline_sale_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
