<?php

namespace Database\Seeders;

use App\Models\MarketplaceStoreChannel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MarketplaceStoreChannelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stores = [
            [
                'store_name' => 'Prima',
                'marketplace_name' => 'Shopee',
                'marketplace_store_url' => null,
                'description' => null,
            ],
            [
                'store_name' => 'Prima',
                'marketplace_name' => 'Tokopedia Tiktok Shop',
                'marketplace_store_url' => null,
                'description' => null,
            ],
            [
                'store_name' => 'Rajawali',
                'marketplace_name' => 'Shopee',
                'marketplace_store_url' => null,
                'description' => null,
            ],
            [
                'store_name' => 'Rajawali',
                'marketplace_name' => 'Tokopedia Tiktok Shop',
                'marketplace_store_url' => null,
                'description' => null,
            ],
        ];

        foreach ($stores as $store) {
            MarketplaceStoreChannel::create($store);
        }
    }
}
