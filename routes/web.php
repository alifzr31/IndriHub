<?php

use App\Http\Controllers\AdsReportController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CampaignProductController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FollowUpCustomerController;
use App\Http\Controllers\GlobalSearchController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MarketplaceStoreChannelController;
use App\Http\Controllers\MarketplaceMappingController;
use App\Http\Controllers\TodoController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OfflineSaleController;
use App\Http\Controllers\OnlineSaleController;
use App\Http\Controllers\ProductCatalogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocialMediaReportController;
use App\Http\Controllers\SocialMediaTargetController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'login'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('authenticate');
});

Route::middleware('auth')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

    // Global Omnisearch
    Route::get('/search/global', [GlobalSearchController::class, 'search'])->name('search.global');

    // Profil Saya
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Manajemen User
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('users', [UserController::class, 'store'])->name('users.store');
    Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // Manajemen Role
    Route::get('roles', [RoleController::class, 'index'])->name('roles.index');
    Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create');
    Route::post('roles', [RoleController::class, 'store'])->name('roles.store');
    Route::get('roles/{role}', [RoleController::class, 'show'])->name('roles.show');
    Route::get('roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
    Route::put('roles/{role}', [RoleController::class, 'update'])->name('roles.update');
    Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');

    // Manajemen Konsumen
    Route::post('customers/import', [CustomerController::class, 'import'])->name('customers.import');
    Route::get('customers/template', [CustomerController::class, 'template'])->name('customers.template');
    Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('customers/search', [CustomerController::class, 'search'])->name('customers.search');
    Route::get('customers/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    Route::get('customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');

    // Follow Up Konsumen
    Route::get('follow-ups', [FollowUpCustomerController::class, 'index'])->name('follow-ups.index');
    Route::post('follow-ups', [FollowUpCustomerController::class, 'store'])->name('follow-ups.store');
    Route::patch('follow-ups/{followUpCustomer}/mark-done', [FollowUpCustomerController::class, 'markDone'])->name('follow-ups.mark-done');
    Route::delete('follow-ups/{followUpCustomer}', [FollowUpCustomerController::class, 'destroy'])->name('follow-ups.destroy');

    // To Do Tim
    Route::get('todos', [TodoController::class, 'index'])->name('todos.index');
    Route::post('todos', [TodoController::class, 'store'])->name('todos.store');
    Route::put('todos/{todo}', [TodoController::class, 'update'])->name('todos.update');
    Route::patch('todos/{todo}/toggle', [TodoController::class, 'toggle'])->name('todos.toggle');
    Route::patch('todos/{todo}/move', [TodoController::class, 'move'])->name('todos.move');
    Route::delete('todos/{todo}', [TodoController::class, 'destroy'])->name('todos.destroy');

    // Manajemen Produk
    Route::get('product-categories/export', [ProductCategoryController::class, 'export'])->name('product-categories.export');
    Route::post('product-categories/import', [ProductCategoryController::class, 'import'])->name('product-categories.import');
    Route::get('product-categories/template', [ProductCategoryController::class, 'template'])->name('product-categories.template');
    Route::resource('product-categories', ProductCategoryController::class)->except(['show']);

    // Katalog Produk
    Route::get('product-catalog', [ProductCatalogController::class, 'index'])->name('product-catalog.index');
    Route::get('product-catalog/pdf', [ProductCatalogController::class, 'exportPdf'])->name('product-catalog.pdf');

    // Master Produk
    Route::post('products/bulk-up', [ProductController::class, 'bulkUpdateUp'])->name('products.bulk-up');
    Route::post('products/bulk-delete', [ProductController::class, 'bulkDelete'])->name('products.bulk-delete');
    Route::patch('products/{product}/inline-up', [ProductController::class, 'inlineUpdateUp'])->name('products.inline-up');
    Route::get('products/export', [ProductController::class, 'export'])->name('products.export');
    Route::post('products/import', [ProductController::class, 'import'])->name('products.import');
    Route::get('products/template', [ProductController::class, 'template'])->name('products.template');
    Route::resource('products', ProductController::class)->except(['show']);

    // Master Toko
    Route::get('marketplace-store-channels/export', [MarketplaceStoreChannelController::class, 'export'])->name('marketplace-store-channels.export');
    Route::post('marketplace-store-channels/import', [MarketplaceStoreChannelController::class, 'import'])->name('marketplace-store-channels.import');
    Route::get('marketplace-store-channels/template', [MarketplaceStoreChannelController::class, 'template'])->name('marketplace-store-channels.template');
    Route::resource('marketplace-store-channels', MarketplaceStoreChannelController::class)->except(['show']);

    // Marketplace Mapping
    Route::post('marketplace-mappings/bulk-delete', [MarketplaceMappingController::class, 'bulkDelete'])->name('marketplace-mappings.bulk-delete');
    Route::get('marketplace-mappings/export', [MarketplaceMappingController::class, 'export'])->name('marketplace-mappings.export');
    Route::post('marketplace-mappings/import', [MarketplaceMappingController::class, 'import'])->name('marketplace-mappings.import');
    Route::get('marketplace-mappings/template', [MarketplaceMappingController::class, 'template'])->name('marketplace-mappings.template');
    Route::resource('marketplace-mappings', MarketplaceMappingController::class)->except(['show']);

    // Campaigns (Event & Promo)
    Route::post('campaigns/bulk-delete', [CampaignController::class, 'bulkDelete'])->name('campaigns.bulk-delete');
    Route::get('campaigns/export', [CampaignController::class, 'export'])->name('campaigns.export');
    Route::post('campaigns/import', [CampaignController::class, 'import'])->name('campaigns.import');
    Route::get('campaigns/template', [CampaignController::class, 'template'])->name('campaigns.template');
    Route::put('campaigns/{campaign}/approve', [CampaignController::class, 'approve'])->name('campaigns.approve');
    Route::put('campaigns/{campaign}/reject', [CampaignController::class, 'reject'])->name('campaigns.reject');
    Route::resource('campaigns', CampaignController::class);
    Route::get('campaigns/{campaign}/products/template', [CampaignProductController::class, 'template'])->name('campaign-products.template');
    Route::get('campaigns/{campaign}/products/export', [CampaignProductController::class, 'export'])->name('campaign-products.export');
    Route::post('campaigns/{campaign}/products/import', [CampaignProductController::class, 'import'])->name('campaign-products.import');
    Route::post('campaigns/{campaign}/products', [CampaignProductController::class, 'store'])->name('campaign-products.store');
    Route::post('campaigns/{campaign}/products/bulk-delete', [CampaignProductController::class, 'bulkDelete'])->name('campaign-products.bulk-delete');
    Route::put('campaigns/{campaign}/products/{campaignProduct}', [CampaignProductController::class, 'update'])->name('campaign-products.update');
    Route::delete('campaigns/{campaign}/products/{campaignProduct}', [CampaignProductController::class, 'destroy'])->name('campaign-products.destroy');

    // Penjualan Offline
    Route::get('offline-sales/export', [OfflineSaleController::class, 'export'])->name('offline-sales.export');
    Route::post('offline-sales/import', [OfflineSaleController::class, 'import'])->name('offline-sales.import');
    Route::get('offline-sales/template', [OfflineSaleController::class, 'template'])->name('offline-sales.template');
    Route::resource('offline-sales', OfflineSaleController::class)->only(['index', 'show', 'store', 'destroy']);
    Route::post('offline-sales/{offlineSale}/invoices', [OfflineSaleController::class, 'storeInvoice'])->name('offline-sales.invoices.store');
    Route::get('offline-sales/{offlineSale}/invoices/{invoice}/pdf', [OfflineSaleController::class, 'downloadPdf'])->name('offline-sales.invoices.pdf');

    // Penjualan Online
    Route::get('online-sales/export', [OnlineSaleController::class, 'export'])->name('online-sales.export');
    Route::post('online-sales/import', [OnlineSaleController::class, 'import'])->name('online-sales.import');
    Route::get('online-sales/template', [OnlineSaleController::class, 'template'])->name('online-sales.template');
    Route::get('online-sales/returns', [OnlineSaleController::class, 'returns'])->name('online-sales.returns');
    Route::put('online-sales/items/{id}/reason', [OnlineSaleController::class, 'updateItemReason'])->name('online-sales.items.reason');
    Route::resource('online-sales', OnlineSaleController::class)->only(['index', 'show']);

    // Laporan Iklan
    Route::get('ads-reports/export', [AdsReportController::class, 'export'])->name('ads-reports.export');
    Route::post('ads-reports/import', [AdsReportController::class, 'import'])->name('ads-reports.import');
    Route::get('ads-reports/template', [AdsReportController::class, 'template'])->name('ads-reports.template');
    Route::resource('ads-reports', AdsReportController::class)->except(['show']);


    // Laporan Sosmed
    Route::get('social-media-reports/export', [SocialMediaReportController::class, 'export'])->name('social-media-reports.export');
    Route::post('social-media-reports/import', [SocialMediaReportController::class, 'import'])->name('social-media-reports.import');
    Route::get('social-media-reports/template', [SocialMediaReportController::class, 'template'])->name('social-media-reports.template');
    Route::resource('social-media-reports', SocialMediaReportController::class)->except(['show']);

    // Target KPI Sosmed
    Route::resource('social-media-targets', SocialMediaTargetController::class)->except(['show']);
});
