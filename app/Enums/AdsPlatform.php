<?php

namespace App\Enums;

enum AdsPlatform: string
{
    case SHOPEE_ADS = 'shopee_ads';
    case META_ADS = 'meta_ads';
    case TIKTOK_ADS = 'tiktok_ads';

    public function label(): string
    {
        return match ($this) {
            self::SHOPEE_ADS => 'Shopee Ads',
            self::META_ADS => 'Meta Ads',
            self::TIKTOK_ADS => 'TikTok Ads',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::SHOPEE_ADS => 'mgc-shopping-bag-3-core-regular',
            self::META_ADS => 'mgc-meta-core-regular',
            self::TIKTOK_ADS => 'mgc-tiktok-core-regular',
        };
    }
}
