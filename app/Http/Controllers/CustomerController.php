<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Helpers\CryptoHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use App\Services\ExcelImportService;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('show-customer');

        $query = Customer::query();

        // Pencarian berdasarkan nama atau no HP
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('phone_number_hash', CryptoHelper::data_hash($search));
        }

        $sortField = $request->input('sort', 'name');
        $sortDirection = $request->input('direction', 'desc');

        $allowedSortFields = ['name', 'phone_number'];
        $query->sortable($sortField, $sortDirection, $allowedSortFields, 'name', 'desc');

        $perPage = $request->input('per_page', 25);
        $customers = $query->paginate($perPage)->withQueryString();

        return view('customers.index', compact('customers', 'sortField', 'sortDirection'));
    }

    /**
     * Search customers for typeahead/autocomplete.
     */
    public function search(Request $request)
    {
        Gate::authorize('show-customer');

        $query = $request->get('q', '');

        if (empty(trim($query))) {
            return response()->json([]);
        }

        $customers = Customer::where('name', 'like', "%{$query}%")
            ->orWhere('phone_number_hash', CryptoHelper::data_hash($query))
            ->orderBy('name')
            ->limit(10)
            ->get();

        $results = $customers->map(function ($customer) {
            return [
                'id' => $customer->id,
                'name' => $customer->name,
                'phone_number' => $customer->phone_number,
                'address' => $customer->address,
            ];
        });

        return response()->json($results);
    }

    /**
     * Import customers from Excel/CSV file.
     */
    public function import(Request $request)
    {
        Gate::authorize('import-customer');

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            $expectedHeaders = [
                'Nama Lengkap (Wajib)',
                'No. Handphone/Whatsapp (Opsional)',
                'Alamat Lengkap (Opsional)',
                'Keterangan (Opsional)'
            ];

            $stats = ExcelImportService::import($request->file('file'), $expectedHeaders, function ($row) {
                $name = trim($row[0] ?? '');
                $phone = trim($row[1] ?? '');
                $address = trim($row[2] ?? '');
                $description = trim($row[3] ?? '');

                if (empty($name)) return ['action' => 'skipped'];

                $cleanPhone = null;
                $phoneHash = null;

                if (!empty($phone)) {
                    $cleanPhone = preg_replace('/\D+/', '', $phone);
                    if (str_starts_with($cleanPhone, '0')) {
                        $cleanPhone = '62' . substr($cleanPhone, 1);
                    }
                    if (!empty($cleanPhone)) {
                        $phoneHash = CryptoHelper::data_hash($cleanPhone);
                    }
                }

                $customer = null;

                if ($phoneHash) {
                    // Rule 1: Find by Phone Number
                    $customer = Customer::where('phone_number_hash', $phoneHash)->first();
                } else {
                    // Rule 2: Find by exact Name (only among those who have no phone number to be safe)
                    $customer = Customer::where('name', $name)->whereNull('phone_number_hash')->first();
                }

                if ($customer) {
                    // Update existing
                    $customer->update([
                        'name' => $name,
                        'address' => $address,
                        'description' => $description,
                        'phone_number' => $cleanPhone
                    ]);
                    return ['action' => 'updated'];
                } else {
                    // Insert new
                    Customer::create([
                        'name' => $name,
                        'phone_number' => $cleanPhone,
                        'address' => $address,
                        'description' => $description
                    ]);
                    return ['action' => 'imported'];
                }
            });

            $imported = $stats['imported'] ?? 0;
            $updated = $stats['updated'] ?? 0;

            return redirect()->route('customers.index')
                ->with('success', "Berhasil memproses data! ($imported data baru ditambahkan, $updated data diperbarui).");
        } catch (\Exception $e) {
            return redirect()->route('customers.index')
                ->with('error', 'Gagal mengimpor data. Error: ' . $e->getMessage());
        }
    }

    /**
     * Download CSV template for importing customers.
     */
    public function template()
    {
        Gate::authorize('create-customer');

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set Headers
        $sheet->setCellValue('A1', 'Nama Lengkap (Wajib)');
        $sheet->setCellValue('B1', 'No. Handphone/Whatsapp (Opsional)');
        $sheet->setCellValue('C1', 'Alamat Lengkap (Opsional)');
        $sheet->setCellValue('D1', 'Keterangan (Opsional)');

        // Set Data
        $sheet->setCellValue('A2', 'Budi Santoso');
        $sheet->setCellValueExplicit('B2', '081234567890', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
        $sheet->setCellValue('C2', 'Jl. Wastukencana No. 123, Babakan Ciamis, Sumur Bandung, Kota Bandung, Jawa Barat 40117');
        $sheet->setCellValue('D2', 'Pelanggan VIP');

        // Auto-size columns
        $sheet->getColumnDimension('A')->setAutoSize(true);
        $sheet->getColumnDimension('B')->setAutoSize(true);
        $sheet->getColumnDimension('C')->setAutoSize(true);
        $sheet->getColumnDimension('D')->setAutoSize(true);

        // Format No HP column as text to prevent dropping leading zero
        $sheet->getStyle('B:B')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);

        // Header styling
        $sheet->getStyle('A1:D1')->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFEEEEEE'],
            ],
        ]);

        $writer = new Xlsx($spreadsheet);
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="Template_Import_Konsumen.xlsx"',
            'Cache-Control' => 'max-age=0',
        ];

        return response()->stream(function () use ($writer) {
            $writer->save('php://output');
        }, 200, $headers);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create-customer');

        return view('customers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create-customer');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        Customer::create($validated);

        return redirect()->route('customers.index')->with('success', 'Data konsumen berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        Gate::authorize('edit-customer');

        return view('customers.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        Gate::authorize('edit-customer');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')->with('success', 'Data konsumen berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        Gate::authorize('delete-customer');

        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Data konsumen berhasil dihapus.');
    }
}
