<?php

namespace App\Helpers;

class PermissionHelper
{
    /**
     * Mengelompokkan permission berdasarkan nama modulnya.
     */
    public static function getGroup(string $permissionName): string
    {
        // Extract the module name (everything after the first dash)
        $parts = explode('-', $permissionName, 2);
        $module = $parts[1] ?? $permissionName;

        $groups = [
            'dashboard' => 'Dashboard',
            'user' => 'Master User',
            'role' => 'Master Role User',
            'customer' => 'Master Konsumen',
            'follow-up' => 'Follow Up Konsumen',
            'todo' => 'To Do',
            'product-category' => 'Master Kategori',
            'product' => 'Master Produk',
            'product-catalog' => 'Katalog Produk',
            'store-channel' => 'Master Toko',
            'marketplace-mapping' => 'Marketplace Mapping',
            'offline-sale' => 'Penjualan Offline',
            'online-sale' => 'Penjualan Online',
            'campaign' => 'Event & Campaign',
            'ads-report' => 'Laporan Iklan',
            'social-media-report' => 'Laporan Sosmed',
            'social-media-target' => 'Target KPI Sosmed',
        ];

        return $groups[$module] ?? ucwords(str_replace('-', ' ', $module));
    }

    /**
     * Menerjemahkan action menjadi bahasa Indonesia yang ramah pengguna.
     */
    public static function getLabel(string $permissionName): string
    {
        $parts = explode('-', $permissionName, 2);
        $action = $parts[0] ?? '';

        $actions = [
            'show' => 'Melihat Data',
            'create' => 'Menambah Data',
            'edit' => 'Mengubah Data',
            'delete' => 'Menghapus Data',
            'import' => 'Mengimpor Data',
            'export' => 'Mengekspor Data',
            'complete' => 'Menyelesaikan',
            'move' => 'Memindahkan',
            'approve' => 'Menyetujui/Menolak',
        ];

        return $actions[$action] ?? ucwords(str_replace('-', ' ', $action));
    }

    /**
     * Mengembalikan group dan label secara lengkap, berguna untuk di tabel Index.
     * Contoh: "Menambah Data (Master User)"
     */
    public static function getFullLabel(string $permissionName): string
    {
        $label = self::getLabel($permissionName);
        $group = self::getGroup($permissionName);

        return "{$label} ({$group})";
    }
}
