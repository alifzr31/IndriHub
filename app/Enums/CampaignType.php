<?php

namespace App\Enums;

enum CampaignType: string
{
    case SHOPEE_LOKAL = 'shopee_lokal';
    case TOKOPEDIA_TIKTOK = 'tokopedia_tiktok';
    case BIG_CAMPAIGN = 'big_campaign';
    case STORE_DISCOUNT = 'store_discount';

    public function label(): string
    {
        return match ($this) {
            self::SHOPEE_LOKAL => 'Shopee Lokal',
            self::TOKOPEDIA_TIKTOK => 'Tokopedia & TikTok',
            self::BIG_CAMPAIGN => 'Big Campaign (Multi Channel)',
            self::STORE_DISCOUNT => 'Diskon Toko',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::SHOPEE_LOKAL => 'orange',
            self::TOKOPEDIA_TIKTOK => 'emerald',
            self::BIG_CAMPAIGN => 'blue',
            self::STORE_DISCOUNT => 'indigo',
        };
    }
}
