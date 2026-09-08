<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Sortable;

class Product extends Model
{
    use HasFactory, HasUuids, Sortable;

    protected $fillable = [
        'category_id',
        'code',
        'name',
        'unit',
        'base_cost',
        'marketplace_markup_percent',
        'offline_price',
        'supplier',
        'product_group',
        'channel',
        'product_image_url',
        'product_image_file',
        'stock_qty',
        'purchase_date',
    ];

    protected $casts = [
        'purchase_date' => 'datetime',
        'base_cost' => 'integer',
        'offline_price' => 'integer',
        'marketplace_cost' => 'integer',
        'stock_qty' => 'integer',
        'marketplace_markup_percent' => 'decimal:2',
    ];

    public function getFormattedBaseCostAttribute()
    {
        return 'Rp ' . number_format($this->base_cost, 0, ',', '.');
    }

    public function getFormattedMarketplaceCostAttribute()
    {
        return 'Rp ' . number_format($this->marketplace_cost, 0, ',', '.');
    }

    public function getFormattedOfflinePriceAttribute()
    {
        return 'Rp ' . number_format($this->offline_price, 0, ',', '.');
    }

    public function getFormattedMarketplaceMarkupPercentAttribute()
    {
        return rtrim(rtrim(number_format($this->marketplace_markup_percent, 2, '.', ''), '0'), '.');
    }

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id', 'id');
    }

    public function offlineSaleItems()
    {
        return $this->hasMany(OfflineSaleItem::class, 'product_id', 'id');
    }

    public function marketplaceProductMapping()
    {
        return $this->hasMany(marketplaceProductMapping::class, 'product_id', 'id');
    }
}
