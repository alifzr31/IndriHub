<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Sortable;

class OnlineSale extends Model
{
    use HasFactory, HasUuids, Sortable;

    protected $fillable = [
        'marketplace_store_channel_id',
        'order_number',
        'status',
        'payment_time',
        'total_amount',
        'shipping_provider',
        'receipt_number'
    ];

    protected $casts = [
        'payment_time' => 'datetime',
        'total_amount' => 'decimal:2',
        'status' => \App\Enums\OnlineSaleStatus::class,
    ];

    public function marketplaceStoreChannel()
    {
        return $this->belongsTo(MarketplaceStoreChannel::class);
    }

    public function items()
    {
        return $this->hasMany(OnlineSaleItem::class);
    }
}
