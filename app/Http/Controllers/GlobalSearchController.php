<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\OnlineSale;
use App\Models\OfflineSale;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class GlobalSearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        $results = [];

        if (empty(trim($query))) {
            return response()->json([]);
        }

        // 1. Search Menus (Static)
        $menus = $this->searchMenus($query);
        if (!empty($menus)) {
            $results[] = [
                'group' => 'Menu Utama',
                'items' => $menus,
            ];
        }

        // 2. Search Products
        if (Gate::allows('show-product') || Gate::allows('edit-product')) {
            $products = Product::where('code', 'LIKE', "%{$query}%")
                ->orWhere('name', 'LIKE', "%{$query}%")
                ->limit(5)
                ->get()
                ->map(function ($product) use ($query) {
                    // Tentukan parameter pencarian berdasarkan apa yang dicocokkan
                    $searchParam = $product->code; // Default ke kode
                    if (stripos($product->name, $query) !== false) {
                        $searchParam = $product->name;
                    } elseif (stripos($product->code, $query) !== false) {
                        $searchParam = $product->code;
                    }

                    return [
                        'title' => $product->name,
                        'subtitle' => 'Kode: ' . $product->code . ' | Stok: ' . $product->stock_quantity,
                        'url' => route('products.index', ['search' => $searchParam]),
                        'icon' => 'mgc-box-3-core-regular'
                    ];
                });

            if ($products->isNotEmpty()) {
                $results[] = [
                    'group' => 'Produk',
                    'items' => $products->toArray(),
                ];
            }
        }

        // 3. Search Customers
        if (Gate::allows('show-customer')) {
            $customers = Customer::where('name', 'LIKE', "%{$query}%")
                ->limit(5)
                ->get()
                ->map(function ($customer) {
                    return [
                        'title' => $customer->name,
                        'subtitle' => $customer->phone_number ?? 'Pelanggan',
                        'url' => route('customers.index', ['search' => $customer->name]),
                        'icon' => 'mgc-user-3-core-regular'
                    ];
                });

            if ($customers->isNotEmpty()) {
                $results[] = [
                    'group' => 'Konsumen',
                    'items' => $customers->toArray(),
                ];
            }
        }

        // 4. Search Online Sales
        if (Gate::allows('show-online-sale')) {
            $onlineSales = OnlineSale::where('order_number', 'LIKE', "%{$query}%")
                ->limit(5)
                ->get()
                ->map(function ($sale) {
                    return [
                        'title' => 'Order: ' . $sale->order_number,
                        'subtitle' => 'Status: ' . ($sale->status ? $sale->status->label() : 'Unknown'),
                        'url' => route('online-sales.show', $sale->id),
                        'icon' => 'mgc-shopping-cart-2-core-regular'
                    ];
                });
            if ($onlineSales->isNotEmpty()) {
                $results[] = [
                    'group' => 'Penjualan Online',
                    'items' => $onlineSales->toArray(),
                ];
            }
        }

        // 5. Search Offline Sales
        if (Gate::allows('show-offline-sale')) {
            $offlineSales = OfflineSale::where('customer_name', 'LIKE', "%{$query}%")
                ->orWhere('notes', 'LIKE', "%{$query}%")
                ->limit(5)
                ->get()
                ->map(function ($sale) {
                    return [
                        'title' => 'Offline Sale: ' . ($sale->customer_name ?? 'Guest'),
                        'subtitle' => 'Total: ' . $sale->formatted_grand_total,
                        'url' => route('offline-sales.show', $sale->id),
                        'icon' => 'mgc-shop-core-regular'
                    ];
                });
            if ($offlineSales->isNotEmpty()) {
                $results[] = [
                    'group' => 'Penjualan Offline',
                    'items' => $offlineSales->toArray(),
                ];
            }
        }


        return response()->json($results);
    }

    private function searchMenus($query)
    {
        $allMenus = [
            ['title' => 'Dashboard', 'url' => route('dashboard'), 'icon' => 'mgc-dashboard-3-core-regular', 'permission' => 'show-dashboard'],
            ['title' => 'Katalog Produk', 'url' => route('product-catalog.index'), 'icon' => 'mgc-book-2-core-regular', 'permission' => 'show-product-catalog'],
            ['title' => 'To Do', 'url' => route('todos.index'), 'icon' => 'mgc-task-2-core-regular', 'permission' => 'show-todo'],
            ['title' => 'Master Toko', 'url' => route('marketplace-store-channels.index'), 'icon' => 'mgc-shop-core-regular', 'permission' => 'show-store-channel'],
            ['title' => 'Marketplace Mapping', 'url' => route('marketplace-mappings.index'), 'icon' => 'mgc-link-core-regular', 'permission' => 'show-store-channel'],
            ['title' => 'Event & Campaign', 'url' => route('campaigns.index'), 'icon' => 'mgc-announcement-core-regular', 'permission' => 'show-campaign'],
            ['title' => 'Penjualan Offline', 'url' => route('offline-sales.index'), 'icon' => 'mgc-shopping-cart-2-core-regular', 'permission' => 'show-offline-sale'],
            ['title' => 'Penjualan Online', 'url' => route('online-sales.index'), 'icon' => 'mgc-shopping-cart-2-core-regular', 'permission' => 'show-online-sale'],
            ['title' => 'Master Kategori', 'url' => route('product-categories.index'), 'icon' => 'mgc-folder-2-core-regular', 'permission' => 'show-product-category'],
            ['title' => 'Master Produk', 'url' => route('products.index'), 'icon' => 'mgc-box-3-core-regular', 'permission' => 'show-product'],
            ['title' => 'Master Konsumen', 'url' => route('customers.index'), 'icon' => 'mgc-group-3-core-regular', 'permission' => 'show-customer'],
            ['title' => 'Follow Up Konsumen', 'url' => route('follow-ups.index'), 'icon' => 'mgc-group-3-core-regular', 'permission' => 'show-follow-up'],
            ['title' => 'Laporan Iklan', 'url' => route('ads-reports.index'), 'icon' => 'mgc-chart-line-core-regular', 'permission' => 'show-ads-report'],
            ['title' => 'Laporan Sosmed', 'url' => route('social-media-reports.index'), 'icon' => 'mgc-thumb-up-core-regular', 'permission' => 'show-social-media-report'],
            ['title' => 'Target KPI Sosmed', 'url' => route('social-media-targets.index'), 'icon' => 'mgc-target-core-regular', 'permission' => 'show-social-media-target'],
            ['title' => 'Master User', 'url' => route('users.index'), 'icon' => 'mgc-group-core-regular', 'permission' => 'show-user'],
            ['title' => 'Master Role User', 'url' => route('roles.index'), 'icon' => 'mgc-group-core-regular', 'permission' => 'show-role'],
        ];

        $matchedMenus = [];
        foreach ($allMenus as $menu) {
            if (Gate::allows($menu['permission']) && stripos($menu['title'], $query) !== false) {
                $matchedMenus[] = [
                    'title' => $menu['title'],
                    'subtitle' => 'Menu',
                    'url' => $menu['url'],
                    'icon' => $menu['icon']
                ];
            }
        }

        return $matchedMenus;
    }
}
