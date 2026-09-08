<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Campaign;
use App\Models\AdsReport;
use App\Models\Todo;
use App\Models\User;
use App\Models\OnlineSale;
use App\Models\OfflineSale;
use App\Enums\OnlineSaleStatus;
use App\Enums\CampaignStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        \Illuminate\Support\Facades\Gate::authorize('show-dashboard');

        $now = now();
        $period = $request->query('period', 'monthly');

        if ($period === 'daily') {
            $currentStart = $now->copy()->startOfDay();
            $currentEnd = $now->copy()->endOfDay();
            $lastStart = $now->copy()->subDay()->startOfDay();
            $lastEnd = $now->copy()->subDay()->endOfDay();
            
            $periodLabel = 'Hari Ini';
            $lastPeriodLabel = 'kemarin';
        } else {
            $currentStart = $now->copy()->startOfMonth();
            $currentEnd = $now->copy()->endOfMonth();
            $lastStart = $now->copy()->subMonth()->startOfMonth();
            $lastEnd = $now->copy()->subMonth()->endOfMonth();
            
            $periodLabel = 'Bulan Ini';
            $lastPeriodLabel = 'bulan lalu';
        }

        // Stats Cards Data
        $totalMasterSku = Product::count();
        $mappedSku = Product::has('marketplaceProductMapping')->count();
        $unmappedSku = $totalMasterSku - $mappedSku;
        $activeEvents = Campaign::where('status', CampaignStatus::APPROVED->value)->count();

        // ---- Omset Online Saat Ini ----
        $totalOnlineSales = OnlineSale::where(function ($q) use ($currentStart, $currentEnd) {
                $q->whereBetween('payment_time', [$currentStart, $currentEnd])
                  ->orWhere(function ($sub) use ($currentStart, $currentEnd) {
                      $sub->whereNull('payment_time')
                          ->whereBetween('created_at', [$currentStart, $currentEnd]);
                  });
            })
            ->whereNotIn('status', [OnlineSaleStatus::CANCELLED->value, OnlineSaleStatus::RETURNED->value])
            ->sum('total_amount');

        // ---- Omset Online Sebelumnya ----
        $totalOnlineSalesLastMonth = OnlineSale::where(function ($q) use ($lastStart, $lastEnd) {
                $q->whereBetween('payment_time', [$lastStart, $lastEnd])
                  ->orWhere(function ($sub) use ($lastStart, $lastEnd) {
                      $sub->whereNull('payment_time')
                          ->whereBetween('created_at', [$lastStart, $lastEnd]);
                  });
            })
            ->whereNotIn('status', [OnlineSaleStatus::CANCELLED->value, OnlineSaleStatus::RETURNED->value])
            ->sum('total_amount');

        // ---- Omset Offline Saat Ini ----
        $totalOfflineSales = OfflineSale::whereBetween('transaction_date', [$currentStart, $currentEnd])
            ->sum('grand_total');

        // ---- Omset Offline Sebelumnya ----
        $totalOfflineSalesLastMonth = OfflineSale::whereBetween('transaction_date', [$lastStart, $lastEnd])
            ->sum('grand_total');

        // MoM Changes (%)
        $onlineSalesMomChange = $totalOnlineSalesLastMonth > 0
            ? round((($totalOnlineSales - $totalOnlineSalesLastMonth) / $totalOnlineSalesLastMonth) * 100, 1)
            : ($totalOnlineSales > 0 ? 100 : 0);

        $offlineSalesMomChange = $totalOfflineSalesLastMonth > 0
            ? round((($totalOfflineSales - $totalOfflineSalesLastMonth) / $totalOfflineSalesLastMonth) * 100, 1)
            : ($totalOfflineSales > 0 ? 100 : 0);

        // Biaya Iklan & Pendapatan Iklan
        $adsThisPeriod = AdsReport::whereBetween('report_date', [
            $period === 'daily' ? $now->toDateString() : $currentStart->toDateString(),
            $period === 'daily' ? $now->toDateString() : $currentEnd->toDateString()
        ]);
            
        $biayaIklan = (clone $adsThisPeriod)->sum('cost');
        $pendapatanIklan = (clone $adsThisPeriod)->sum('revenue');
        $roas = $biayaIklan > 0 ? $pendapatanIklan / $biayaIklan : 0;

        // Task Pending
        $taskPending = Todo::whereNull('finish_date')->count();
        $recentTodos = Todo::with('user')
            ->whereNull('finish_date')
            ->latest()
            ->take(5)
            ->get();

        // Get Users for "Assign Task" dropdown (Admins/Team)
        $users = User::whereHas('roles', function ($q) {
            $q->where('name', 'like', '%admin%')
              ->where('name', '!=', 'superadmin');
        })->orderBy('name')->get();

        // ----------------------------------------------------
        // Chart Data: Tren Omset & Iklan (30 hari terakhir)
        // ----------------------------------------------------
        $startDate = $now->copy()->subDays(29)->startOfDay();
        $endDate = $now->copy()->endOfDay();

        $onlineSalesTrend = OnlineSale::selectRaw('DATE(COALESCE(payment_time, created_at)) as date, SUM(total_amount) as total')
            ->whereBetween(DB::raw('COALESCE(payment_time, created_at)'), [$startDate, $endDate])
            ->whereNotIn('status', [OnlineSaleStatus::CANCELLED->value, OnlineSaleStatus::RETURNED->value])
            ->groupBy('date')
            ->pluck('total', 'date');

        $offlineSalesTrend = OfflineSale::selectRaw('DATE(transaction_date) as date, SUM(grand_total) as total')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->groupBy('date')
            ->pluck('total', 'date');

        $adsSpendTrend = AdsReport::selectRaw('DATE(report_date) as date, SUM(cost) as total')
            ->whereBetween('report_date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->groupBy('date')
            ->pluck('total', 'date');

        $trendLabels = [];
        $trendOnlineData = [];
        $trendOfflineData = [];
        $trendAdsData = [];

        for ($i = 0; $i < 30; $i++) {
            $dateString = $startDate->copy()->addDays($i)->format('Y-m-d');
            $trendLabels[] = \Carbon\Carbon::parse($dateString)->format('d M');
            $trendOnlineData[] = (float) $onlineSalesTrend->get($dateString, 0);
            $trendOfflineData[] = (float) $offlineSalesTrend->get($dateString, 0);
            $trendAdsData[] = (float) $adsSpendTrend->get($dateString, 0);
        }

        // ----------------------------------------------------
        // Pie Chart Data: Distribusi Kategori Produk
        // ----------------------------------------------------
        $categoryDistribution = DB::table('products')
            ->join('product_categories', 'products.category_id', '=', 'product_categories.id')
            ->select('product_categories.name', DB::raw('count(products.id) as total'))
            ->groupBy('product_categories.name')
            ->get();

        $pieLabels = $categoryDistribution->pluck('name')->toArray();
        $pieData = $categoryDistribution->pluck('total')->toArray();

        // ----------------------------------------------------
        // Pending Campaigns List for Approval
        // ----------------------------------------------------
        $pendingCampaignsList = Campaign::with(['marketplaceStoreChannel', 'campaignProducts'])
            ->where('status', CampaignStatus::PENDING->value)
            ->latest()
            ->get();
        $pendingCampaigns = $pendingCampaignsList->count();

        // ----------------------------------------------------
        // Kalender Mini: Event/Campaign Minggu Ini (7 hari ke depan)
        // ----------------------------------------------------
        $weekStart = $now->copy()->startOfDay();
        $weekEnd   = $now->copy()->addDays(6)->endOfDay();
        $upcomingCampaigns = Campaign::with('marketplaceStoreChannel')
            ->where('status', CampaignStatus::APPROVED->value)
            ->where(function ($q) use ($weekStart, $weekEnd) {
                // Event yang masih aktif dalam 7 hari ke depan
                $q->whereBetween('start_date', [$weekStart, $weekEnd])
                  ->orWhere(function ($sub) use ($weekStart, $weekEnd) {
                      $sub->where('start_date', '<=', $weekStart)
                          ->where('end_date', '>=', $weekStart);
                  });
            })
            ->orderBy('start_date')
            ->get();

        // ----------------------------------------------------
        // Top 5 Produk Terlaris (Online: sku_ref + Offline: product_id)
        // ----------------------------------------------------
        // Top dari Online Sales (by sku_ref)
        $topOnlineRaw = DB::table('online_sale_items')
            ->join('online_sales', 'online_sales.id', '=', 'online_sale_items.online_sale_id')
            ->whereMonth(DB::raw('COALESCE(online_sales.payment_time, online_sales.created_at)'), $now->month)
            ->whereYear(DB::raw('COALESCE(online_sales.payment_time, online_sales.created_at)'), $now->year)
            ->whereNotIn('online_sales.status', [OnlineSaleStatus::CANCELLED->value, OnlineSaleStatus::RETURNED->value])
            ->whereNotNull('online_sale_items.sku_ref')
            ->select('online_sale_items.sku_ref as identifier', 'online_sale_items.mp_product_name as name',
                DB::raw('SUM(online_sale_items.qty) as total_qty'),
                DB::raw('SUM(online_sale_items.subtotal) as total_revenue'))
            ->groupBy('online_sale_items.sku_ref', 'online_sale_items.mp_product_name')
            ->orderByDesc('total_revenue')
            ->limit(5)
            ->get();

        // Top dari Offline Sales (by product_id + name)
        $topOfflineRaw = DB::table('offline_sale_items')
            ->join('offline_sales', 'offline_sales.id', '=', 'offline_sale_items.offline_sale_id')
            ->join('products', 'products.id', '=', 'offline_sale_items.product_id')
            ->whereMonth('offline_sales.transaction_date', $now->month)
            ->whereYear('offline_sales.transaction_date', $now->year)
            ->select('products.code as identifier', 'products.name as name',
                DB::raw('SUM(offline_sale_items.qty) as total_qty'),
                DB::raw('SUM(offline_sale_items.qty * offline_sale_items.price) as total_revenue'))
            ->groupBy('products.code', 'products.name')
            ->orderByDesc('total_revenue')
            ->limit(5)
            ->get();

        // Merge & ambil top 5 gabungan
        $topProductsMerged = collect();
        foreach ($topOnlineRaw as $item) {
            $topProductsMerged->push([
                'name'    => $item->name,
                'channel' => 'Online',
                'qty'     => $item->total_qty,
                'revenue' => $item->total_revenue,
            ]);
        }
        foreach ($topOfflineRaw as $item) {
            $topProductsMerged->push([
                'name'    => $item->name,
                'channel' => 'Offline',
                'qty'     => $item->total_qty,
                'revenue' => $item->total_revenue,
            ]);
        }
        $topProducts = $topProductsMerged->sortByDesc('revenue')->take(5)->values();

        return view('dashboard.index', compact(
            'period', 'periodLabel', 'lastPeriodLabel',
            'totalMasterSku', 'mappedSku', 'unmappedSku', 'activeEvents',
            'totalOnlineSales', 'totalOfflineSales',
            'totalOnlineSalesLastMonth', 'totalOfflineSalesLastMonth',
            'onlineSalesMomChange', 'offlineSalesMomChange',
            'biayaIklan', 'roas', 'taskPending', 'recentTodos', 'users',
            'trendLabels', 'trendOnlineData', 'trendOfflineData', 'trendAdsData',
            'pieLabels', 'pieData', 'pendingCampaigns', 'pendingCampaignsList',
            'upcomingCampaigns', 'topProducts'
        ));
    }
}

