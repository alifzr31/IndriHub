<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Sortable;

class MarketplaceStoreChannel extends Model
{
    use HasFactory, HasUuids, Sortable;

    protected $fillable = [
        'store_name',
        'marketplace_name',
        'marketplace_store_url',
        'description',
    ];
}
