<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use App\Traits\Sortable;

class Campaign extends Model
{
    use HasFactory, HasUuids, Sortable;

    protected $fillable = [
        'marketplace_store_channel_id',
        'name',
        'type',
        'start_date',
        'end_date',
        'import_deadline',
        'status'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'import_deadline' => 'date',
        'status' => \App\Enums\CampaignStatus::class,
        'type' => \App\Enums\CampaignType::class,
    ];

    public function marketplaceStoreChannel()
    {
        return $this->belongsTo(MarketplaceStoreChannel::class);
    }

    public function campaignProducts()
    {
        return $this->hasMany(CampaignProduct::class);
    }
}
