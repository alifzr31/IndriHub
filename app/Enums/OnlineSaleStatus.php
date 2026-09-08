<?php

namespace App\Enums;

enum OnlineSaleStatus: string
{
    case UNPAID = 'unpaid';
    case PACKED = 'packed';
    case SHIPPED = 'shipped';
    case DELIVERED = 'delivered';
    case COMPLETED = 'completed';
    case PARTIALLY_COMPLETED = 'partially_completed';
    case RETURNED = 'returned';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::UNPAID => 'Belum Bayar',
            self::PACKED => 'Dikemas',
            self::SHIPPED => 'Dikirim',
            self::DELIVERED => 'Diterima',
            self::COMPLETED => 'Selesai',
            self::PARTIALLY_COMPLETED => 'Selesai Sebagian',
            self::RETURNED => 'Pengembalian',
            self::CANCELLED => 'Batal',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::COMPLETED => 'emerald',
            self::PARTIALLY_COMPLETED => 'teal',
            self::CANCELLED => 'red',
            self::SHIPPED => 'blue',
            self::DELIVERED => 'indigo',
            default => 'amber',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::COMPLETED => 'mgc-check-circle-core-regular',
            self::PARTIALLY_COMPLETED => 'mgc-check-circle-core-regular',
            self::CANCELLED => 'mgc-close-circle-core-regular',
            self::SHIPPED => 'mgc-truck-core-regular',
            self::DELIVERED => 'mgc-box-3-core-regular',
            default => 'mgc-time-core-regular',
        };
    }

    public static function fromLabel(string $label): ?self
    {
        // Remove trailing/leading spaces and case-insensitive check
        $normalizedLabel = strtolower(trim($label));

        foreach (self::cases() as $case) {
            if (strtolower($case->label()) === $normalizedLabel) {
                return $case;
            }
        }

        // Additional fallback mappings just in case user typo
        return match ($normalizedLabel) {
            'belum dibayar' => self::UNPAID,
            'dibatalkan' => self::CANCELLED,
            'retur' => self::RETURNED,
            'selesai sebagian' => self::PARTIALLY_COMPLETED,
            default => null,
        };
    }
}
