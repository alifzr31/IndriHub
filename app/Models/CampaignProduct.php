<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Sortable;

class CampaignProduct extends Model
{
    use HasFactory, HasUuids, Sortable;

    protected $fillable = [
        'campaign_id',
        'marketplace_product_mapping_id',
        'initial_normal_price',
        'discount_percent',
        'promo_price',
        'promo_stock',
        'max_purchase'
    ];

    protected $casts = [
        'initial_normal_price' => 'decimal:2',
        'discount_percent' => 'decimal:2',
        'promo_price' => 'decimal:2',
        'promo_stock' => 'integer',
        'max_purchase' => 'integer',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }

    public function marketplaceProductMapping()
    {
        return $this->belongsTo(MarketplaceProductMapping::class);
    }
}
