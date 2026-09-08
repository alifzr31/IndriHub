<?php

namespace App\Enums;

enum SocialMediaPlatform: string
{
    case FACEBOOK = 'facebook';
    case INSTAGRAM = 'instagram';
    case TIKTOK = 'tiktok';
    case YOUTUBE = 'youtube';

    public function label(): string
    {
        return match ($this) {
            self::FACEBOOK => 'Facebook',
            self::INSTAGRAM => 'Instagram',
            self::TIKTOK => 'TikTok',
            self::YOUTUBE => 'YouTube',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::FACEBOOK => 'mgc-facebook-core-regular',
            self::INSTAGRAM => 'mgc-instagram-core-regular',
            self::TIKTOK => 'mgc-tiktok-core-regular',
            self::YOUTUBE => 'mgc-youtube-core-regular',
        };
    }
}
