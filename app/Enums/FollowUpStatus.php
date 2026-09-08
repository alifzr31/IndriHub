<?php

namespace App\Enums;

enum FollowUpStatus: string
{
    case CONTACTING = 'contacting';
    case INTERESTED = 'interested';
    case CLOSED = 'closed';
    case NO_RESPONSE = 'no_response';
    case CANCELLED = 'cancelled';
    case FOLLOWED_UP = 'followed_up';

    public function label(): string
    {
        return match ($this) {
            self::CONTACTING => 'Menghubungi',
            self::INTERESTED => 'Tertarik',
            self::CLOSED => 'Beli (Closing)',
            self::NO_RESPONSE => 'Tidak Respon',
            self::CANCELLED => 'Batal',
            self::FOLLOWED_UP => 'Sudah Follow Up',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::CONTACTING => 'blue',
            self::INTERESTED => 'amber',
            self::CLOSED => 'emerald',
            self::NO_RESPONSE => 'slate',
            self::CANCELLED => 'red',
            self::FOLLOWED_UP => 'indigo',
        };
    }
}
