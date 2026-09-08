<?php

namespace App\Http\Controllers;

use App\Services\ExcelExportService;
use App\Models\MarketplaceProductMapping;
use App\Models\MarketplaceStoreChannel;
use App\Models\Product;
use App\Services\ExcelImportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use App\Traits\ParsesNumericValues;

class MarketplaceMappingController extends Controller
{
    use ParsesNumericValues;
    public function index(Request $request)
    {
        Gate::authorize('show-marketplace-mapping');

        $query = MarketplaceProductMapping::with(['marketplaceStoreChannel', 'product', 'campaignProducts.campaign']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('mp_product_name', 'like', "%{$search}%")
                    ->orWhere('mp_sku', 'like', "%{$search}%")
                    ->orWhereHas('product', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('marketplaceStoreChannel', function ($q3) use ($search) {
                        $q3->where('store_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('channel')) {
            $query->where('marketplace_store_channel_id', $request->channel);
        }

        if ($request->input('event_campaign') === 'true') {
            $query->whereHas('campaignProducts');
        }

        if ($request->input('margin') === 'minus') {
            $query->whereHas('product', function ($q) {
                $q->whereRaw('marketplace_product_mappings.mp_normal_price > 0')
                    ->whereRaw('(marketplace_product_mappings.mp_normal_price * 0.80) < (products.marketplace_cost * marketplace_product_mappings.bundling_qty + marketplace_product_mappings.admin_fee + marketplace_product_mappings.add_cost)');
            });
        }

        $sortField = $request->input('sort', 'created_at');
        $sortDirection = $request->input('direction', 'desc');

        $allowedSorts = [
            'mp_product_name',
            'mp_variation_code',
            'mp_normal_price',
            'total_hpp',
            'normal_margin',
            'created_at',
        ];

        $sort = in_array($sortField, $allowedSorts) ? $sortField : 'created_at';
        $direction = in_array($sortDirection, ['asc', 'desc']) ? $sortDirection : 'desc';

        if (in_array($sort, ['total_hpp', 'normal_margin'])) {
            $query->select('marketplace_product_mappings.*')
                ->join('products', 'marketplace_product_mappings.product_id', '=', 'products.id');

            if ($sort === 'total_hpp') {
                $query->orderByRaw('(products.marketplace_cost * marketplace_product_mappings.bundling_qty + marketplace_product_mappings.admin_fee + marketplace_product_mappings.add_cost) ' . $direction);
            } else if ($sort === 'normal_margin') {
                $query->orderByRaw('((marketplace_product_mappings.mp_normal_price - (products.marketplace_cost * marketplace_product_mappings.bundling_qty + marketplace_product_mappings.admin_fee + marketplace_product_mappings.add_cost)) / NULLIF(marketplace_product_mappings.mp_normal_price, 0)) ' . $direction);
            }
        } else {
            $query->orderBy($sort, $direction);
        }

        $mappings = $query->paginate(10)->withQueryString();
        $channels = MarketplaceStoreChannel::orderBy('store_name')->get();

        $totalMappings = MarketplaceProductMapping::count();
        $minusMarginMappings = MarketplaceProductMapping::whereHas('product', function ($q) {
            $q->whereRaw('marketplace_product_mappings.mp_normal_price > 0')
                ->whereRaw('(marketplace_product_mappings.mp_normal_price * 0.80) < (products.marketplace_cost * marketplace_product_mappings.bundling_qty + marketplace_product_mappings.admin_fee + marketplace_product_mappings.add_cost)');
        })->count();

        $eventCampaigns = MarketplaceProductMapping::whereHas('campaignProducts')->count();

        return view('marketplace_mappings.index', compact('mappings', 'channels', 'totalMappings', 'minusMarginMappings', 'eventCampaigns') + ['sortField' => $sort, 'sortDirection' => $direction]);
    }

    public function create()
    {
        $channels = MarketplaceStoreChannel::orderBy('store_name')->get();
        $products = Product::orderBy('name')->get();

        return view('marketplace_mappings.create', compact('channels', 'products'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create-marketplace-mapping');

        $validated = $request->validate([
            'marketplace_store_channel_id' => 'required|exists:marketplace_store_channels,id',
            'product_id' => 'required|exists:products,id',
            'mp_product_code' => 'required|string|max:255',
            'mp_variation_code' => 'required|string|max:255',
            'mp_product_name' => 'required|string|max:255',
            'mp_variation_rules' => 'nullable|string|max:255',
            'mp_sku' => 'nullable|string|max:255|unique:marketplace_product_mappings,mp_sku',
            'bundling_qty' => 'required|integer|min:1',
            'minimum_purchase' => 'required|integer|min:1',
            'add_cost' => 'required|numeric|min:0',
            'mp_normal_price' => 'required|numeric|min:0',
        ]);

        // Default admin fee is 1250 / minimum_purchase
        $validated['admin_fee'] = 1250 / $validated['minimum_purchase'];

        MarketplaceProductMapping::create($validated);

        return redirect()->route('marketplace-mappings.index')->with('success', 'Mapping produk berhasil ditambahkan.');
    }

    public function edit(MarketplaceProductMapping $marketplace_mapping)
    {
        Gate::authorize('edit-marketplace-mapping');

        $channels = MarketplaceStoreChannel::orderBy('store_name')->get();
        $products = Product::orderBy('name')->get();

        return view('marketplace_mappings.edit', compact('marketplace_mapping', 'channels', 'products'));
    }

    public function update(Request $request, MarketplaceProductMapping $marketplace_mapping)
    {
        Gate::authorize('edit-marketplace-mapping');

        $validated = $request->validate([
            'marketplace_store_channel_id' => 'required|exists:marketplace_store_channels,id',
            'product_id' => 'required|exists:products,id',
            'mp_product_code' => 'required|string|max:255',
            'mp_variation_code' => 'required|string|max:255',
            'mp_product_name' => 'required|string|max:255',
            'mp_variation_rules' => 'nullable|string|max:255',
            'mp_sku' => 'nullable|string|max:255|unique:marketplace_product_mappings,mp_sku,' . $marketplace_mapping->id,
            'bundling_qty' => 'required|integer|min:1',
            'minimum_purchase' => 'required|integer|min:1',
            'add_cost' => 'required|numeric|min:0',
            'mp_normal_price' => 'required|numeric|min:0',
        ]);

        $validated['admin_fee'] = 1250 / $validated['minimum_purchase'];

        $marketplace_mapping->update($validated);

        return redirect()->route('marketplace-mappings.index')->with('success', 'Mapping produk berhasil diperbarui.');
    }

    public function destroy(MarketplaceProductMapping $marketplace_mapping)
    {
        Gate::authorize('delete-marketplace-mapping');

        $marketplace_mapping->delete();
        return back()->with('success', 'Mapping produk berhasil dihapus.');
    }

    public function bulkDelete(Request $request)
    {
        Gate::authorize('delete-marketplace-mapping');

        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:marketplace_product_mappings,id',
        ]);

        MarketplaceProductMapping::whereIn('id', $request->ids)->delete();

        return back()->with('success', count($request->ids) . ' mapping produk berhasil dihapus.');
    }

    public function export(Request $request)
    {
        Gate::authorize('export-marketplace-mapping');

        $query = MarketplaceProductMapping::with(['marketplaceStoreChannel', 'product'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('mp_product_name', 'like', "%{$search}%")
                    ->orWhere('mp_sku', 'like', "%{$search}%")
                    ->orWhereHas('product', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('marketplaceStoreChannel', function ($q3) use ($search) {
                        $q3->where('store_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('channel')) {
            $query->where('marketplace_store_channel_id', $request->channel);
        }

        $mappings = $query->get();

        return ExcelExportService::download('Data_Marketplace_Mapping_' . date('Ymd_His') . '.xlsx', function ($spreadsheet, $sheet) use ($mappings) {
            // Set Headers
            $headers = [
                'A1' => 'CHANNEL TOKO',
                'B1' => 'KODE BARANG MASTER',
                'C1' => 'NAMA BARANG MASTER',
                'D1' => 'NAMA PRODUK MP',
                'E1' => 'KODE VARIASI MP',
                'F1' => 'SKU MP',
                'G1' => 'ATURAN PENJUALAN',
                'H1' => 'TAMBAHAN BIAYA',
                'I1' => 'HARGA NORMAL MP'
            ];

            foreach ($headers as $cell => $text) {
                $sheet->setCellValue($cell, $text);
            }

            ExcelExportService::styleHeader($sheet, 'A1:I1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'I');

            // Set Data
            $row = 2;
            foreach ($mappings as $mapping) {
                $channelName = $mapping->marketplaceStoreChannel->store_name . ' ' . $mapping->marketplaceStoreChannel->marketplace_name;

                $sheet->setCellValue('A' . $row, $channelName);
                $sheet->setCellValueExplicit('B' . $row, $mapping->product->code, DataType::TYPE_STRING);
                $sheet->setCellValue('C' . $row, $mapping->product->name);
                $sheet->setCellValue('D' . $row, $mapping->mp_product_name);
                $sheet->setCellValueExplicit('E' . $row, $mapping->mp_variation_code, DataType::TYPE_STRING);
                $sheet->setCellValueExplicit('F' . $row, $mapping->mp_sku, DataType::TYPE_STRING);
                $sheet->setCellValue('G' . $row, 'Beli minimal ' . $mapping->minimum_purchase . ' pcs (Bundle ' . $mapping->bundling_qty . ' pcs)');
                $sheet->setCellValue('H' . $row, (float) $mapping->add_cost + (float) $mapping->admin_fee);
                $sheet->setCellValue('I' . $row, (float) $mapping->mp_normal_price);
                $row++;
            }
        });
    }

    public function template()
    {
        Gate::authorize('create-marketplace-mapping');

        return ExcelExportService::download('Template_Import_Marketplace_Mapping.xlsx', function ($spreadsheet, $sheet) {
            // 10 Headers exactly as requested, formatted to match other templates
            $headers = [
                'A1' => 'KODE BARANG (WAJIB)',
                'B1' => 'KODE PRODUK MP',
                'C1' => 'KODE VARIASI MP',
                'D1' => 'NAMA PRODUK MP',
                'E1' => 'VARIAN',
                'F1' => 'SKU MP',
                'G1' => 'BUNDLING QTY',
                'H1' => 'MIN BELI',
                'I1' => 'PACKING COST',
                'J1' => 'HARGA NORMAL (WAJIB)',
            ];

            foreach ($headers as $cell => $text) {
                $sheet->setCellValue($cell, $text);
            }

            ExcelExportService::styleHeader($sheet, 'A1:J1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'J');

            // Example data
            $exampleData = [
                'A2' => '56761894711',
                'B2' => '431034180278',
                'C2' => '431034180278',
                'D2' => 'Tangki Air Stainless',
                'E2' => '500L',
                'F2' => '500L',
                'G2' => 1,
                'H2' => 1,
                'I2' => 600,
                'J2' => 5644007,
            ];

            foreach ($exampleData as $cell => $value) {
                if (in_array(substr($cell, 0, 1), ['A', 'B', 'C', 'E', 'F'])) {
                    $sheet->setCellValueExplicit($cell, $value, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                } else {
                    $sheet->setCellValue($cell, $value);
                }
            }
        });
    }

    public function import(Request $request)
    {
        Gate::authorize('import-marketplace-mapping');

        $request->validate([
            'marketplace_store_channel_id' => 'required|exists:marketplace_store_channels,id',
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            $expectedHeaders = [
                'KODE BARANG (WAJIB)',
                'KODE PRODUK MP',
                'KODE VARIASI MP',
                'NAMA PRODUK MP',
                'VARIAN',
                'SKU MP',
                'BUNDLING QTY',
                'MIN BELI',
                'PACKING COST',
                'HARGA NORMAL (WAJIB)',
            ];

            // Fetch all products keyed by code for fast lookup (case-insensitive)
            $productsByCode = [];
            foreach (Product::all() as $product) {
                $productsByCode[strtolower(trim($product->code))] = $product->id;
            }

            $channelId = $request->marketplace_store_channel_id;

            $stats = ExcelImportService::import($request->file('file'), $expectedHeaders, function ($row) use ($productsByCode, $channelId) {
                $kodeBarang = trim($row[0] ?? '');

                // Abaikan jika kode barang kosong (sesuai kesepakatan)
                if (empty($kodeBarang)) {
                    return ['action' => 'skipped'];
                }

                $mpProductCode = trim($row[1] ?? '');
                $mpVariationCode = trim($row[2] ?? '');
                $mpProductName = trim($row[3] ?? '');
                $mpVariationRules = trim($row[4] ?? '') ?: null;
                $mpSku = trim($row[5] ?? '') ?: null;
                $bundlingQty = $this->parseNumericValue($row[6] ?? 1);
                $minBeli = $this->parseNumericValue($row[7] ?? 1);
                $packingCost = $this->parseNumericValue($row[8] ?? 0);
                $hargaNormal = $this->parseNumericValue($row[9] ?? 0);

                $kodeBarangKey = strtolower($kodeBarang);

                if (!array_key_exists($kodeBarangKey, $productsByCode)) {
                    throw new \Exception("Produk dengan kode '{$kodeBarang}' tidak ditemukan di Master Produk.");
                }

                $productId = $productsByCode[$kodeBarangKey];

                $minPurchaseQty = (int)round($minBeli) ?: 1;

                $data = [
                    'marketplace_store_channel_id' => $channelId,
                    'product_id' => $productId,
                    'mp_product_code' => $mpProductCode,
                    'mp_variation_code' => $mpVariationCode,
                    'mp_product_name' => $mpProductName,
                    'mp_variation_rules' => $mpVariationRules,
                    'mp_sku' => $mpSku,
                    'bundling_qty' => (int)round($bundlingQty) ?: 1,
                    'minimum_purchase' => $minPurchaseQty,
                    'add_cost' => $packingCost,
                    'admin_fee' => 1250 / $minPurchaseQty,
                    'mp_normal_price' => $hargaNormal,
                ];

                // Check jika mapping dengan store & mp_sku (atau product_id) sudah ada
                $existingMapping = MarketplaceProductMapping::where('marketplace_store_channel_id', $channelId)
                    ->where(function ($q) use ($mpSku, $productId) {
                        if (!empty($mpSku)) {
                            $q->where('mp_sku', $mpSku);
                        } else {
                            $q->where('product_id', $productId);
                        }
                    })->first();

                if ($existingMapping) {
                    $existingMapping->update($data);
                    return ['action' => 'updated'];
                } else {
                    MarketplaceProductMapping::create($data);
                    return ['action' => 'imported'];
                }
            });

            $imported = $stats['imported'] ?? 0;
            $updated = $stats['updated'] ?? 0;

            return redirect()->route('marketplace-mappings.index')
                ->with('success', "Berhasil memproses data! ($imported baru ditambahkan, $updated diperbarui).");
        } catch (\Exception $e) {
            return redirect()->route('marketplace-mappings.index')
                ->with('error', 'Gagal mengimpor data. Error: ' . $e->getMessage());
        }
    }
}
