<?php

namespace App\Enums;

enum TodoPriority: string
{
    case LOW = 'low';
    case MEDIUM = 'medium';
    case HIGH = 'high';

    public function label(): string
    {
        return match ($this) {
            self::LOW => 'Rendah',
            self::MEDIUM => 'Sedang',
            self::HIGH => 'Tinggi',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::LOW => 'emerald',
            self::MEDIUM => 'amber',
            self::HIGH => 'red',
        };
    }
}
