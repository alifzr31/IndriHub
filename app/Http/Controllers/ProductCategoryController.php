<?php

namespace App\Http\Controllers;

use App\Services\ExcelExportService;
use App\Services\ExcelImportService;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ProductCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('show-product-category');

        $search = $request->get('search');
        $sortField = $request->get('sort', 'code');
        $sortDirection = $request->get('direction', 'desc');

        $allowedSorts = [
            'code',
            'name',
            'description'
        ];

        $categories = ProductCategory::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->sortable($sortField, $sortDirection, $allowedSorts, 'code', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('product-categories.index', [
            'categories' => $categories,
            'search' => $search,
            'sortField' => $sortField,
            'sortDirection' => $sortDirection
        ]);
    }

    /**
     * Import product categories from Excel/CSV file.
     */
    public function import(Request $request)
    {
        Gate::authorize('import-product-category');

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {

            $expectedHeaders = [
                'Kode Kategori (Wajib)',
                'Kategori Marketplace (Wajib)',
                'Deskripsi (Opsional)'
            ];

            $stats = ExcelImportService::import($request->file('file'), $expectedHeaders, function ($row) {
                $code = trim($row[0] ?? '');
                $name = trim($row[1] ?? '');
                $description = trim($row[2] ?? '');

                if (empty($code) || empty($name)) return ['action' => 'skipped'];

                $category = ProductCategory::where('code', $code)->first();

                if ($category) {
                    // Update existing
                    $category->update([
                        'name' => $name,
                        'description' => $description ?: null,
                    ]);
                    return ['action' => 'updated'];
                } else {
                    // Insert new
                    ProductCategory::create([
                        'code' => $code,
                        'name' => $name,
                        'description' => $description ?: null,
                    ]);
                    return ['action' => 'imported'];
                }
            });

            $imported = $stats['imported'] ?? 0;
            $updated = $stats['updated'] ?? 0;

            return redirect()->route('product-categories.index')
                ->with('success', "Berhasil memproses data! ($imported data baru ditambahkan, $updated data diperbarui).");
        } catch (\Exception $e) {
            return redirect()->route('product-categories.index')
                ->with('error', 'Gagal mengimpor data. Error: ' . $e->getMessage());
        }
    }

    /**
     * Download CSV template for importing product categories.
     */
    public function template()
    {
        Gate::authorize('create-product-category');

        return ExcelExportService::download('Template_Import_Kategori_Produk.xlsx', function ($spreadsheet, $sheet) {
            // Set Headers
            $sheet->setCellValue('A1', 'Kode Kategori (Wajib)');
            $sheet->setCellValue('B1', 'Kategori Marketplace (Wajib)');
            $sheet->setCellValue('C1', 'Deskripsi (Opsional)');

            // Set Data
            $sheet->setCellValue('A2', 'KTR-001');
            $sheet->setCellValue('B2', 'Elektronik');
            $sheet->setCellValue('C2', 'Kategori untuk semua barang elektronik dan gadget');

            ExcelExportService::styleHeader($sheet, 'A1:C1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'C');
        });
    }

    /**
     * Export product categories to Excel.
     */
    public function export(Request $request)
    {
        Gate::authorize('export-product-category');

        $search = $request->get('search');
        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');

        $categories = ProductCategory::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->orderBy($sort, $direction)
            ->get();

        return ExcelExportService::download('Data_Kategori_Marketplace_' . date('Ymd_His') . '.xlsx', function ($spreadsheet, $sheet) use ($categories) {
            // Set Headers
            $sheet->setCellValue('A1', 'Kode Kategori');
            $sheet->setCellValue('B1', 'Kategori Marketplace');
            $sheet->setCellValue('C1', 'Deskripsi');
            $sheet->setCellValue('D1', 'Tanggal Dibuat');

            ExcelExportService::styleHeader($sheet, 'A1:D1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'D');

            // Set Data
            $row = 2;
            foreach ($categories as $category) {
                $sheet->setCellValueExplicit('A' . $row, $category->code, DataType::TYPE_STRING);
                $sheet->setCellValue('B' . $row, $category->name);
                $sheet->setCellValue('C' . $row, $category->description);
                $sheet->setCellValue('D' . $row, $category->created_at->format('Y-m-d H:i:s'));
                $row++;
            }
        });
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create-product-category');
        return view('product-categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create-product-category');

        $request->validate([
            'code' => 'required|string|max:255|unique:product_categories,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        ProductCategory::create([
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('product-categories.index')
            ->with('success', 'Kategori produk berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductCategory $productCategory)
    {
        Gate::authorize('edit-product-category');
        return view('product-categories.edit', compact('productCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductCategory $productCategory)
    {
        Gate::authorize('edit-product-category');

        $request->validate([
            'code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('product_categories')->ignore($productCategory->id),
            ],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $productCategory->update([
            'code' => $request->code,
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('product-categories.index')
            ->with('success', 'Data kategori produk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductCategory $productCategory)
    {
        Gate::authorize('delete-product-category');

        $productCategory->delete();

        return redirect()->route('product-categories.index')
            ->with('success', 'Kategori produk berhasil dihapus.');
    }
}
