<?php

namespace App\Http\Controllers;

use App\Services\ExcelExportService;
use App\Services\ExcelImportService;
use App\Models\Campaign;
use App\Models\CampaignProduct;
use App\Models\MarketplaceProductMapping;
use App\Models\MarketplaceStoreChannel;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

class CampaignController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('show-campaign');

        $sortField = $request->get('sort', 'name');
        $sortDirection = $request->get('direction', 'desc');

        $allowedSorts = [
            'name',
            'type',
            'marketplace_store_channel_id',
            'start_date',
            'import_deadline'
        ];

        $query = Campaign::with('marketplaceStoreChannel')->sortable($sortField, $sortDirection, $allowedSorts, 'name', 'desc');

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        if ($request->filled('channel')) {
            $query->where('marketplace_store_channel_id', $request->channel);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $campaigns = $query->paginate(10)->withQueryString();
        $channels = MarketplaceStoreChannel::orderBy('store_name')->get();
        $allCampaigns = Campaign::with('marketplaceStoreChannel')->get();

        return view('campaigns.index', [
            'campaigns' => $campaigns,
            'channels' => $channels,
            'allCampaigns' => $allCampaigns,
            'sortField' => $sortField,
            'sortDirection' => $sortDirection
        ]);
    }

    public function create()
    {
        Gate::authorize('create-campaign');

        $channels = MarketplaceStoreChannel::orderBy('store_name')->get();
        return view('campaigns.create', compact('channels'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create-campaign');

        $validated = $request->validate([
            'marketplace_store_channel_id' => 'required|exists:marketplace_store_channels,id',
            'name' => 'required|string|max:255',
            'type' => ['required', \Illuminate\Validation\Rule::enum(\App\Enums\CampaignType::class)],
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'import_deadline' => 'nullable|date',
        ]);

        $validated['status'] = \App\Enums\CampaignStatus::PENDING;

        Campaign::create($validated);

        return redirect()->route('campaigns.index')
            ->with('success', 'Event / Campaign berhasil ditambahkan.');
    }

    public function show(Request $request, Campaign $campaign)
    {
        Gate::authorize('show-campaign');

        $campaign->load('marketplaceStoreChannel');
        
        $query = $campaign->campaignProducts()->select('campaign_products.*')->with('marketplaceProductMapping.product');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('marketplaceProductMapping', function ($q) use ($search) {
                $q->where('mp_product_name', 'like', "%{$search}%")
                    ->orWhere('mp_sku', 'like', "%{$search}%")
                    ->orWhereHas('product', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->input('margin') === 'minus') {
            $query->whereHas('marketplaceProductMapping', function ($q) {
                $q->whereHas('product', function ($q2) {
                    $q2->whereRaw('campaign_products.promo_price > 0')
                       ->whereRaw('(campaign_products.promo_price * 0.80) < (products.marketplace_cost * marketplace_product_mappings.bundling_qty + marketplace_product_mappings.admin_fee + marketplace_product_mappings.add_cost)');
                });
            });
        }

        $sortField = $request->input('sort', 'created_at');
        $sortDirection = $request->input('direction', 'desc');

        $allowedSorts = [
            'mp_product_name',
            'initial_normal_price',
            'discount_percent',
            'promo_price',
            'promo_margin',
            'promo_stock',
            'max_purchase_qty',
            'created_at'
        ];

        $sort = in_array($sortField, $allowedSorts) ? $sortField : 'created_at';
        $direction = in_array($sortDirection, ['asc', 'desc']) ? $sortDirection : 'desc';

        if ($sort === 'mp_product_name') {
            $query->join('marketplace_product_mappings', 'campaign_products.marketplace_product_mapping_id', '=', 'marketplace_product_mappings.id')
                ->orderBy('marketplace_product_mappings.mp_product_name', $direction);
        } elseif ($sort === 'promo_margin') {
            $query->join('marketplace_product_mappings', 'campaign_products.marketplace_product_mapping_id', '=', 'marketplace_product_mappings.id')
                  ->join('products', 'marketplace_product_mappings.product_id', '=', 'products.id')
                  ->orderByRaw('((campaign_products.promo_price - (products.marketplace_cost * marketplace_product_mappings.bundling_qty + marketplace_product_mappings.admin_fee + marketplace_product_mappings.add_cost)) / NULLIF(campaign_products.promo_price, 0)) ' . $direction);
        } else {
            $query->orderBy($sort, $direction);
        }

        $campaignProducts = $query->paginate(15)->withQueryString();

        $availableMappings = MarketplaceProductMapping::with('product')
            ->where('marketplace_store_channel_id', $campaign->marketplace_store_channel_id)
            ->whereNotIn('id', function ($query) use ($campaign) {
                $query->select('marketplace_product_mapping_id')
                    ->from('campaign_products')
                    ->where('campaign_id', $campaign->id);
            })
            ->get();

        $overlappingCampaigns = Campaign::where('marketplace_store_channel_id', $campaign->marketplace_store_channel_id)
            ->where('id', '!=', $campaign->id)
            ->where('start_date', '<=', $campaign->end_date)
            ->where('end_date', '>=', $campaign->start_date)
            ->get(['id', 'name']);

        $overlappingCampaignIds = $overlappingCampaigns->pluck('id');

        $overlappingMappings = CampaignProduct::with('campaign:id,name')
            ->whereIn('campaign_id', $overlappingCampaignIds)
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->marketplace_product_mapping_id => $item->campaign->name];
            })
            ->toArray();

        $categories = ProductCategory::orderBy('name')->get();

        $totalProductsCount = $campaign->campaignProducts()->count();

        $minusMarginProductsCount = $campaign->campaignProducts()
            ->join('marketplace_product_mappings', 'campaign_products.marketplace_product_mapping_id', '=', 'marketplace_product_mappings.id')
            ->join('products', 'marketplace_product_mappings.product_id', '=', 'products.id')
            ->whereRaw('campaign_products.promo_price > 0')
            ->whereRaw('(campaign_products.promo_price * 0.80) < (products.marketplace_cost * marketplace_product_mappings.bundling_qty + marketplace_product_mappings.admin_fee + marketplace_product_mappings.add_cost)')
            ->count();

        return view('campaigns.show', compact('campaign', 'campaignProducts', 'availableMappings', 'categories', 'overlappingMappings', 'sort', 'direction', 'minusMarginProductsCount', 'totalProductsCount'));
    }

    public function edit(Campaign $campaign)
    {
        Gate::authorize('edit-campaign');

        $channels = MarketplaceStoreChannel::orderBy('store_name')->get();
        return view('campaigns.edit', compact('campaign', 'channels'));
    }

    public function update(Request $request, Campaign $campaign)
    {
        Gate::authorize('edit-campaign');

        $validated = $request->validate([
            'marketplace_store_channel_id' => 'required|exists:marketplace_store_channels,id',
            'name' => 'required|string|max:255',
            'type' => ['required', \Illuminate\Validation\Rule::enum(\App\Enums\CampaignType::class)],
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'import_deadline' => 'nullable|date',
        ]);

        $campaign->update($validated);

        return redirect()->route('campaigns.index')
            ->with('success', 'Event / Campaign berhasil diperbarui.');
    }

    public function destroy(Campaign $campaign)
    {
        Gate::authorize('delete-campaign');

        $campaign->delete();

        return redirect()->route('campaigns.index')
            ->with('success', 'Event / Campaign berhasil dihapus.');
    }

    public function bulkDelete(Request $request)
    {
        Gate::authorize('delete-campaign');

        $ids = $request->input('ids');
        if (empty($ids)) {
            return redirect()->route('campaigns.index')
                ->with('error', 'Tidak ada data yang dipilih untuk dihapus.');
        }

        Campaign::whereIn('id', $ids)->delete();

        return redirect()->route('campaigns.index')
            ->with('success', count($ids) . ' data berhasil dihapus.');
    }

    public function approve(Campaign $campaign)
    {
        Gate::authorize('approve-campaign');
        $campaign->update(['status' => \App\Enums\CampaignStatus::APPROVED]);
        return back()->with('success', 'Campaign berhasil disetujui.');
    }

    public function reject(Campaign $campaign)
    {
        Gate::authorize('approve-campaign');
        $campaign->update(['status' => \App\Enums\CampaignStatus::REJECTED]);
        return back()->with('success', 'Campaign telah ditolak.');
    }

    public function template()
    {
        Gate::authorize('create-campaign');

        return ExcelExportService::download('Template_Campaign.xlsx', function ($spreadsheet, $sheet) {
            $headers = [
                'Nama Campaign (Wajib)',
                'Nama Channel Store (Wajib)',
                'Tipe (Wajib)',
                'Tanggal Mulai (YYYY-MM-DD HH:MM)',
                'Tanggal Selesai (YYYY-MM-DD HH:MM)',
                'Batas Import (YYYY-MM-DD)'
            ];

            $column = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($column . '1', $header);
                $column++;
            }

            ExcelExportService::styleHeader($sheet, 'A1:F1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'F');

            // Add 1 example row
            $sheet->setCellValue('A2', 'Promo Akhir Bulan');
            $sheet->setCellValue('B2', 'Prima Shopee');
            $sheet->setCellValue('C2', 'Flash Sale');
            $sheet->setCellValue('D2', '2026-08-30 00:00');
            $sheet->setCellValue('E2', '2026-08-31 23:59');
            $sheet->setCellValue('F2', '2026-08-29');
        });
    }

    public function export()
    {
        Gate::authorize('export-campaign');

        $campaigns = Campaign::with('marketplaceStoreChannel')->get();

        return ExcelExportService::download('Export_Campaign.xlsx', function ($spreadsheet, $sheet) use ($campaigns) {
            $headers = [
                'Nama Campaign (Wajib)',
                'Nama Channel Store (Wajib)',
                'Tipe (Wajib)',
                'Tanggal Mulai (YYYY-MM-DD HH:MM)',
                'Tanggal Selesai (YYYY-MM-DD HH:MM)',
                'Batas Import (YYYY-MM-DD)'
            ];

            $column = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($column . '1', $header);
                $column++;
            }

            ExcelExportService::styleHeader($sheet, 'A1:F1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'F');

            $row = 2;
            foreach ($campaigns as $cp) {
                $channelStr = $cp->marketplaceStoreChannel ? $cp->marketplaceStoreChannel->store_name . ' ' . $cp->marketplaceStoreChannel->marketplace_name : '';
                $sheet->setCellValue('A' . $row, $cp->name);
                $sheet->setCellValue('B' . $row, $channelStr);
                $sheet->setCellValue('C' . $row, $cp->type);
                $sheet->setCellValue('D' . $row, $cp->start_date ? $cp->start_date->format('Y-m-d H:i') : '');
                $sheet->setCellValue('E' . $row, $cp->end_date ? $cp->end_date->format('Y-m-d H:i') : '');
                $sheet->setCellValue('F' . $row, $cp->import_deadline ? $cp->import_deadline->format('Y-m-d') : '');
                $row++;
            }
        });
    }

    public function import(Request $request)
    {
        Gate::authorize('import-campaign');

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240'
        ]);

        try {
            $expectedHeaders = [
                'Nama Campaign (Wajib)',
                'Nama Channel Store (Wajib)',
                'Tipe (Wajib)',
                'Tanggal Mulai (YYYY-MM-DD HH:MM)',
                'Tanggal Selesai (YYYY-MM-DD HH:MM)',
                'Batas Import (YYYY-MM-DD)'
            ];

            $channels = MarketplaceStoreChannel::all();
            $notFoundCount = 0;

            $stats = ExcelImportService::import($request->file('file'), $expectedHeaders, function ($row) use ($channels, &$notFoundCount) {
                $name = trim($row[0] ?? '');
                $channelStr = trim($row[1] ?? '');
                $type = trim($row[2] ?? '');

                if (empty($name) || empty($channelStr) || empty($type)) return ['action' => 'skipped'];

                $startDate = trim($row[3] ?? '');
                $endDate = trim($row[4] ?? '');
                $deadline = trim($row[5] ?? '');

                $channel = $channels->first(function ($c) use ($channelStr) {
                    return ($c->store_name . ' ' . $c->marketplace_name) === $channelStr;
                });

                if (!$channel) {
                    $notFoundCount++;
                    return ['action' => 'skipped'];
                }

                $existing = Campaign::where('name', $name)
                    ->where('marketplace_store_channel_id', $channel->id)
                    ->first();

                if ($existing) {
                    $existing->update([
                        'type' => $type,
                        'start_date' => $startDate ?: $existing->start_date,
                        'end_date' => $endDate ?: $existing->end_date,
                        'import_deadline' => $deadline ?: $existing->import_deadline,
                    ]);
                    return ['action' => 'updated'];
                } else {
                    Campaign::create([
                        'marketplace_store_channel_id' => $channel->id,
                        'name' => $name,
                        'type' => $type,
                        'start_date' => $startDate ?: null,
                        'end_date' => $endDate ?: null,
                        'import_deadline' => $deadline ?: null,
                        'status' => \App\Enums\CampaignStatus::PENDING
                    ]);
                    return ['action' => 'imported'];
                }
            });

            $addedCount = $stats['imported'] ?? 0;
            $updatedCount = $stats['updated'] ?? 0;

            $message = "Import selesai. {$addedCount} campaign baru ditambahkan, {$updatedCount} campaign diupdate.";
            if ($notFoundCount > 0) {
                $message .= " ({$notFoundCount} baris gagal karena channel toko tidak ditemukan).";
            }

            return redirect()->route('campaigns.index')->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengimport data: ' . $e->getMessage());
        }
    }
}
