<?php

namespace App\Http\Controllers;

use App\Services\ExcelExportService;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Traits\ParsesNumericValues;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\ExcelImportService;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class ProductController extends Controller
{
    use ParsesNumericValues;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('show-product');

        $query = Product::with(['category', 'marketplaceProductMapping.marketplaceStoreChannel']);

        // Search logic
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('supplier', 'like', "%{$search}%")
                    ->orWhere('product_group', 'like', "%{$search}%");
            });
        }

        $totalChannels = \App\Models\MarketplaceStoreChannel::count();

        // Integration status logic
        if ($request->filled('integration_status') && $request->integration_status !== 'semua') {
            if ($request->integration_status === 'terintegrasi') {
                $query->has('marketplaceProductMapping', '=', $totalChannels);
            } elseif ($request->integration_status === 'sebagian') {
                $query->has('marketplaceProductMapping', '>', 0)
                    ->has('marketplaceProductMapping', '<', $totalChannels);
            } elseif ($request->integration_status === 'belum_terintegrasi') {
                $query->doesntHave('marketplaceProductMapping');
            }
        }


        $sortField = $request->input('sort', 'code');
        $sortDirection = $request->input('direction', 'desc');

        $allowedSorts = [
            'code',
            'name',
            'base_cost',
            'offline_price',
            'stock_qty',
            'purchase_date',
            'created_at'
        ];

        $query->sortable($sortField, $sortDirection, $allowedSorts, 'code', 'desc');

        $products = $query->paginate(10)->withQueryString();

        // Calculate Stats
        $totalProducts = Product::count();

        // Integrated Products (at least 1 mapping)
        $integratedProducts = Product::has('marketplaceProductMapping', '>', 0)->count();


        return view('products.index', compact(
            'products',
            'sortField',
            'sortDirection',
            'totalProducts',
            'integratedProducts'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create-product');

        $categories = ProductCategory::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {
        Gate::authorize('create-product');

        Product::create($request->validated());

        return redirect()->route('products.index')->with('success', 'Master Produk berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        Gate::authorize('edit-product');

        $categories = ProductCategory::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        Gate::authorize('edit-product');

        $product->update($request->validated());

        return redirect()->route('products.index')->with('success', 'Data Master Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        Gate::authorize('delete-product');

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Master Produk berhasil dihapus.');
    }

    /**
     * Bulk update UP % for selected products.
     */
    public function bulkUpdateUp(Request $request)
    {
        Gate::authorize('edit-product');

        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:products,id',
            'up_percentage' => 'required|numeric|min:0|max:1000',
        ]);

        Product::whereIn('id', $request->ids)->update([
            'marketplace_markup_percent' => $request->up_percentage,
        ]);

        return redirect()->route('products.index')->with('success', count($request->ids) . ' produk berhasil diperbarui persentase UP-nya.');
    }

    /**
     * Inline update UP % for a single product.
     */
    public function inlineUpdateUp(Request $request, Product $product)
    {
        Gate::authorize('edit-product');

        $request->validate([
            'up_percentage' => 'required|numeric|min:0|max:1000',
        ]);

        $product->update([
            'marketplace_markup_percent' => $request->up_percentage,
        ]);

        return redirect()->back()->with('success', 'UP % untuk produk ' . $product->name . ' berhasil diperbarui.');
    }

    /**
     * Bulk delete selected products.
     */
    public function bulkDelete(Request $request)
    {
        Gate::authorize('delete-product');

        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:products,id',
        ]);

        Product::whereIn('id', $request->ids)->delete();

        return redirect()->route('products.index')->with('success', count($request->ids) . ' produk berhasil dihapus secara massal.');
    }

    /**
     * Export products to Excel.
     */
    public function export(Request $request)
    {
        Gate::authorize('export-product');

        $query = Product::with(['category']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('supplier', 'like', "%{$search}%")
                    ->orWhere('product_group', 'like', "%{$search}%");
            });
        }

        $products = $query->latest()->get();

        return ExcelExportService::download('Data_Master_Produk_' . date('Ymd_His') . '.xlsx', function ($spreadsheet, $sheet) use ($products) {
            $headers = [
                'A1' => 'KODE BARANG (WAJIB)',
                'B1' => 'NAMA BARANG (WAJIB)',
                'C1' => 'HPP DASAR (WAJIB)',
                'D1' => 'UP %',
                'E1' => 'HARGA OFFLINE',
                'F1' => 'SATUAN (WAJIB)',
                'G1' => 'SUPPLIER',
                'H1' => 'KELOMPOK',
                'I1' => 'KODE KATEGORI',
                'J1' => 'QTY SALDO',
                'K1' => 'TANGGAL BELI (YYYY-MM-DD HH:MM)'
            ];

            foreach ($headers as $cell => $text) {
                $sheet->setCellValue($cell, $text);
            }

            ExcelExportService::styleHeader($sheet, 'A1:K1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'K');

            // Set Data
            $row = 2;
            foreach ($products as $product) {
                $sheet->setCellValueExplicit('A' . $row, $product->code, DataType::TYPE_STRING);
                $sheet->setCellValue('B' . $row, $product->name);
                $sheet->setCellValue('C' . $row, $product->base_cost);
                $sheet->setCellValue('D' . $row, $product->marketplace_markup_percent);
                $sheet->setCellValue('E' . $row, $product->offline_price);
                $sheet->setCellValue('F' . $row, $product->unit);
                $sheet->setCellValue('G' . $row, $product->supplier);
                $sheet->setCellValue('H' . $row, $product->product_group);
                $sheet->setCellValue('I' . $row, $product->category ? $product->category->code : '');
                $sheet->setCellValue('J' . $row, $product->stock_qty);
                $sheet->setCellValue('K' . $row, $product->purchase_date ? $product->purchase_date->format('Y-m-d H:i') : '');
                $row++;
            }
        });
    }

    /**
     * Download CSV template for importing products.
     */
    public function template()
    {
        Gate::authorize('create-product');

        return ExcelExportService::download('Template_Import_Produk.xlsx', function ($spreadsheet, $sheet) {
            $headers = [
                'A1' => 'KODE BARANG (WAJIB)',
                'B1' => 'NAMA BARANG (WAJIB)',
                'C1' => 'HPP DASAR (WAJIB)',
                'D1' => 'UP %',
                'E1' => 'HARGA OFFLINE',
                'F1' => 'SATUAN (WAJIB)',
                'G1' => 'SUPPLIER',
                'H1' => 'KELOMPOK',
                'I1' => 'KODE KATEGORI',
                'J1' => 'QTY SALDO',
                'K1' => 'TANGGAL BELI (YYYY-MM-DD HH:MM)'
            ];

            foreach ($headers as $cell => $text) {
                $sheet->setCellValue($cell, $text);
            }

            ExcelExportService::styleHeader($sheet, 'A1:K1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'K');

            // Set Data
            $sheet->setCellValueExplicit('A2', '01560005', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('B2', 'WAJAN ALK TAIWAN NO 42');
            $sheet->setCellValue('C2', '79000');
            $sheet->setCellValue('D2', '10');
            $sheet->setCellValue('E2', '85000');
            $sheet->setCellValue('F2', 'PCS');
            $sheet->setCellValue('G2', 'AGUNG JAYA');
            $sheet->setCellValue('H2', 'ALUMINIUM');
            $sheet->setCellValue('I2', 'KTR-001');
            $sheet->setCellValue('J2', '3');
            $sheet->setCellValue('K2', now()->format('Y-m-d H:i'));
        });
    }

    /**
     * Import products from Excel/CSV file.
     */
    public function import(Request $request)
    {
        Gate::authorize('import-product');

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            $expectedHeaders = [
                'KODE BARANG (WAJIB)',
                'NAMA BARANG (WAJIB)',
                'HPP DASAR (WAJIB)',
                'UP %',
                'HARGA OFFLINE',
                'SATUAN (WAJIB)',
                'SUPPLIER',
                'KELOMPOK',
                'KODE KATEGORI',
                'QTY SALDO',
                'TANGGAL BELI (YYYY-MM-DD HH:MM)'
            ];

            // Fetch all categories keyed by code for fast lookup
            $categoriesByCode = ProductCategory::pluck('id', 'code')->toArray();

            $stats = ExcelImportService::import($request->file('file'), $expectedHeaders, function ($row) use ($categoriesByCode) {
                $productCode = trim($row[0] ?? '');
                $productName = trim($row[1] ?? '');
                $baseCost = $this->parseNumericValue($row[2] ?? 0);
                $markupPercent = $this->parseNumericValue($row[3] ?? 0);
                $offlinePriceRaw = $row[4] ?? null;
                $offlinePrice = $offlinePriceRaw !== null && $offlinePriceRaw !== '' ? $this->parseNumericValue($offlinePriceRaw) : null;
                $unit = trim($row[5] ?? '');
                $supplier = trim($row[6] ?? '');
                $productGroup = trim($row[7] ?? '');
                $categoryCode = trim($row[8] ?? '');
                $stockQty = $this->parseNumericValue($row[9] ?? 0);
                $purchaseDate = trim($row[10] ?? '');

                if (empty($productCode) || empty($productName) || empty($unit) || $baseCost === '') {
                    return ['action' => 'skipped']; // Lewati jika data wajib kosong
                }

                $categoryId = null;
                if (!empty($categoryCode)) {
                    if (array_key_exists($categoryCode, $categoriesByCode)) {
                        $categoryId = $categoriesByCode[$categoryCode];
                    } else {
                        throw new \Exception("Kategori dengan kode '{$categoryCode}' tidak ditemukan. Harap pastikan kode kategori benar atau kosongkan saja.");
                    }
                }

                $data = [
                    'name' => $productName,
                    'base_cost' => (int)round($baseCost),
                    'marketplace_markup_percent' => (float)$markupPercent,
                    'offline_price' => $offlinePrice !== null ? (int)round($offlinePrice) : null,
                    'unit' => $unit,
                    'supplier' => $supplier ?: null,
                    'product_group' => $productGroup ?: null,
                    'category_id' => $categoryId,
                    'stock_qty' => (int)round($stockQty),
                    'purchase_date' => $purchaseDate ?: now(),
                ];

                $existingProduct = Product::where('code', $productCode)->first();

                if ($existingProduct) {
                    $existingProduct->update($data);
                    return ['action' => 'updated'];
                } else {
                    $data['code'] = $productCode;
                    Product::create($data);
                    return ['action' => 'imported'];
                }
            });

            $imported = $stats['imported'] ?? 0;
            $updated = $stats['updated'] ?? 0;

            return redirect()->route('products.index')
                ->with('success', "Berhasil memproses data! ($imported baru ditambahkan, $updated diperbarui).");
        } catch (\Exception $e) {
            return redirect()->route('products.index')
                ->with('error', 'Gagal mengimpor data. Error: ' . $e->getMessage());
        }
    }
}
