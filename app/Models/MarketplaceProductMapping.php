<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class MarketplaceProductMapping extends Model
{
    use HasUuids;

    protected $fillable = [
        'marketplace_store_channel_id',
        'product_id',
        'mp_product_code',
        'mp_variation_code',
        'mp_product_name',
        'mp_variation_rules',
        'mp_sku',
        'bundling_qty',
        'minimum_purchase',
        'add_cost',
        'admin_fee',
        'mp_normal_price',
    ];

    protected $casts = [
        'bundling_qty' => 'integer',
        'minimum_purchase' => 'integer',
        'add_cost' => 'decimal:2',
        'admin_fee' => 'decimal:2',
        'mp_normal_price' => 'decimal:2',
    ];

    public function marketplaceStoreChannel()
    {
        return $this->belongsTo(MarketplaceStoreChannel::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function campaignProducts()
    {
        return $this->hasMany(CampaignProduct::class);
    }

}
