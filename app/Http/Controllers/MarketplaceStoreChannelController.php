<?php

namespace App\Http\Controllers;

use App\Services\ExcelExportService;
use App\Services\ExcelImportService;
use App\Models\MarketplaceStoreChannel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MarketplaceStoreChannelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('show-store-channel');

        $search = $request->get('search');
        $sortField = $request->get('sort', 'store_name');
        $sortDirection = $request->get('direction', 'desc');

        $allowedSorts = [
            'store_name',
            'marketplace_name',
            'description'
        ];

        $stores = MarketplaceStoreChannel::query()
            ->when($search, function ($query) use ($search) {
                $query->where('store_name', 'like', "%{$search}%")
                    ->orWhere('marketplace_name', 'like', "%{$search}%");
            })
            ->sortable($sortField, $sortDirection, $allowedSorts, 'store_name', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('marketplace-store-channels.index', [
            'stores' => $stores,
            'search' => $search,
            'sortField' => $sortField,
            'sortDirection' => $sortDirection
        ]);
    }

    /**
     * Import store channels from Excel/CSV file.
     */
    public function import(Request $request)
    {
        Gate::authorize('import-store-channel');

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {

            $expectedHeaders = [
                'Nama Toko (Wajib)',
                'Nama Marketplace (Opsional)',
                'URL Toko (Opsional)',
                'Deskripsi (Opsional)'
            ];

            $stats = ExcelImportService::import($request->file('file'), $expectedHeaders, function ($row) {
                $storeName = trim($row[0] ?? '');
                $marketplaceName = trim($row[1] ?? '');
                $storeUrl = trim($row[2] ?? '');
                $description = trim($row[3] ?? '');

                if (empty($storeName)) return ['action' => 'skipped'];

                MarketplaceStoreChannel::create([
                    'store_name' => $storeName,
                    'marketplace_name' => $marketplaceName ?: null,
                    'marketplace_store_url' => $storeUrl ?: null,
                    'description' => $description ?: null,
                ]);
                return ['action' => 'imported'];
            });

            $imported = $stats['imported'] ?? 0;

            return redirect()->route('marketplace-store-channels.index')
                ->with('success', "Berhasil memproses data! ($imported data baru ditambahkan).");
        } catch (\Exception $e) {
            return redirect()->route('marketplace-store-channels.index')
                ->with('error', 'Gagal mengimpor data. Error: ' . $e->getMessage());
        }
    }

    /**
     * Download CSV template for importing store channels.
     */
    public function template()
    {
        Gate::authorize('create-store-channel');

        return ExcelExportService::download('Template_Import_Master_Toko.xlsx', function ($spreadsheet, $sheet) {
            // Set Headers
            $sheet->setCellValue('A1', 'Nama Toko (Wajib)');
            $sheet->setCellValue('B1', 'Nama Marketplace (Opsional)');
            $sheet->setCellValue('C1', 'URL Toko (Opsional)');
            $sheet->setCellValue('D1', 'Deskripsi (Opsional)');

            // Set Data
            $sheet->setCellValue('A2', 'Toko Maju Jaya');
            $sheet->setCellValue('B2', 'Shopee');
            $sheet->setCellValue('C2', 'https://shopee.co.id/tokomajujaya');
            $sheet->setCellValue('D2', 'Toko cabang utama');

            ExcelExportService::styleHeader($sheet, 'A1:D1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'D');
        });
    }

    /**
     * Export store channels to Excel.
     */
    public function export(Request $request)
    {
        Gate::authorize('export-store-channel');

        $search = $request->get('search');
        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');

        $stores = MarketplaceStoreChannel::query()
            ->when($search, function ($query) use ($search) {
                $query->where('store_name', 'like', "%{$search}%")
                    ->orWhere('marketplace_name', 'like', "%{$search}%");
            })
            ->orderBy($sort, $direction)
            ->get();

        return ExcelExportService::download('Data_Master_Toko_' . date('Ymd_His') . '.xlsx', function ($spreadsheet, $sheet) use ($stores) {
            // Set Headers
            $sheet->setCellValue('A1', 'Nama Toko');
            $sheet->setCellValue('B1', 'Nama Marketplace');
            $sheet->setCellValue('C1', 'URL Toko');
            $sheet->setCellValue('D1', 'Deskripsi');
            $sheet->setCellValue('E1', 'Tanggal Dibuat');

            ExcelExportService::styleHeader($sheet, 'A1:E1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'E');

            // Set Data
            $row = 2;
            foreach ($stores as $store) {
                $sheet->setCellValueExplicit('A' . $row, $store->store_name, DataType::TYPE_STRING);
                $sheet->setCellValue('B' . $row, $store->marketplace_name);
                $sheet->setCellValue('C' . $row, $store->marketplace_store_url);
                $sheet->setCellValue('D' . $row, $store->description);
                $sheet->setCellValue('E' . $row, $store->created_at->format('Y-m-d H:i:s'));
                $row++;
            }
        });
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create-store-channel');
        return view('marketplace-store-channels.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create-store-channel');

        $request->validate([
            'store_name' => 'required|string|max:255',
            'marketplace_name' => 'nullable|string|max:255',
            'marketplace_store_url' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        MarketplaceStoreChannel::create([
            'store_name' => $request->store_name,
            'marketplace_name' => $request->marketplace_name,
            'marketplace_store_url' => $request->marketplace_store_url,
            'description' => $request->description,
        ]);

        return redirect()->route('marketplace-store-channels.index')
            ->with('success', 'Master Toko berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MarketplaceStoreChannel $marketplaceStoreChannel)
    {
        Gate::authorize('edit-store-channel');
        return view('marketplace-store-channels.edit', compact('marketplaceStoreChannel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MarketplaceStoreChannel $marketplaceStoreChannel)
    {
        Gate::authorize('edit-store-channel');

        $request->validate([
            'store_name' => 'required|string|max:255',
            'marketplace_name' => 'nullable|string|max:255',
            'marketplace_store_url' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $marketplaceStoreChannel->update([
            'store_name' => $request->store_name,
            'marketplace_name' => $request->marketplace_name,
            'marketplace_store_url' => $request->marketplace_store_url,
            'description' => $request->description,
        ]);

        return redirect()->route('marketplace-store-channels.index')
            ->with('success', 'Data Master Toko berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MarketplaceStoreChannel $marketplaceStoreChannel)
    {
        Gate::authorize('delete-store-channel');

        $marketplaceStoreChannel->delete();

        return redirect()->route('marketplace-store-channels.index')
            ->with('success', 'Master Toko berhasil dihapus.');
    }
}
