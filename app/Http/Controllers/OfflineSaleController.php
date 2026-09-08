<?php

namespace App\Http\Controllers;

use App\Services\InvoiceService;
use App\Services\ExcelExportService;
use App\Services\ExcelImportService;
use Illuminate\Http\Request;
use App\Models\OfflineSale;
use App\Models\Product;
use App\Models\Customer;
use App\Models\OfflineSaleItem;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class OfflineSaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('show-offline-sale');

        $query = OfflineSale::with(['customer', 'offlineSaleItems.product', 'offlineSaleInvoices']);

        // Search logic
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone_number', 'like', "%{$search}%")
                    ->orWhere('notes', 'like', "%{$search}%");
            });
        }

        // Sorting logic
        $sortField = $request->input('sort', 'transaction_date');
        $sortDirection = $request->input('direction', 'desc');

        $allowedSorts = [
            'customer_name',
            'transaction_date',
            'grand_total',
            'created_at'
        ];

        $query->sortable($sortField, $sortDirection, $allowedSorts, 'transaction_date', 'desc');
        // Calculate Stats based on query
        $totalOmset = (clone $query)->sum('grand_total');
        $totalQty = \App\Models\OfflineSaleItem::whereIn('offline_sale_id', (clone $query)->select('id'))->sum('qty');

        $offlineSales = $query->paginate(10)->withQueryString();
        $products = Product::select('id', 'code', 'name', 'offline_price', 'stock_qty')
            ->whereNotNull('offline_price')
            ->where('offline_price', '>', 0)
            ->orderBy('name')
            ->get();

        return view('offline_sales.index', compact('offlineSales', 'sortField', 'sortDirection', 'products', 'totalOmset', 'totalQty'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create-offline-sale');

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:255',
            'customer_address' => 'nullable|string',
            'customer_id' => 'nullable|exists:customers,id',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'payment_status' => ['required', \Illuminate\Validation\Rule::enum(\App\Enums\PaymentStatus::class)],
            'current_paid_amount' => 'required_if:payment_status,partial|nullable|numeric|min:1',
        ], [
            'items.required' => 'Pilih minimal satu item produk.',
            'items.min' => 'Pilih minimal satu item produk.',
        ]);

        try {
            DB::beginTransaction();

            $customerId = $request->customer_id;

            // Jika customer tidak ada di DB, tapi nama diisi
            if (!$customerId) {
                $customer = Customer::create([
                    'name' => $request->customer_name,
                    'phone_number' => $request->phone_number,
                    'address' => $request->customer_address,
                ]);
                $customerId = $customer->id;
            }

            $offlineSale = OfflineSale::create([
                'customer_id' => $customerId,
                'customer_name' => $request->customer_name,
                'customer_phone_number' => $request->phone_number,
                'customer_address' => $request->customer_address,
                'transaction_date' => $request->transaction_date,
                'notes' => $request->notes,
                'grand_total' => 0, // dihitung ulang nanti
            ]);

            $grandTotal = 0;

            foreach ($request->items as $itemInput) {
                $qty = $itemInput['qty'];
                $discountPercent = $itemInput['discount_percent'] ?? 0;

                // Get product to read offline_price
                $product = Product::where('id', $itemInput['product_id'])->first();

                if (!$product) {
                    throw new \Exception("Salah satu produk tidak ditemukan.");
                }

                // Get price from product offline_price (fallback to 0 if not set)
                $price = $product->offline_price ?? 0;

                $offlineSale->offlineSaleItems()->create([
                    'product_id' => $product->id,
                    'price' => $price,
                    'discount_percent' => $discountPercent,
                    'qty' => $qty,
                    // Subtotal is automatically stored correctly thanks to the virtual column 
                    // `storedAs('(price - (price * (discount_percent / 100))) * qty')` on DB level, but we manually calculate for grandTotal here
                ]);

                $subtotal = ($price - ($price * ($discountPercent / 100))) * $qty;
                $grandTotal += $subtotal;
            }

            $offlineSale->update([
                'grand_total' => $grandTotal,
                'payment_status' => $request->payment_status,
            ]);

            if ($request->payment_status !== \App\Enums\PaymentStatus::UNPAID->value) {
                $paymentStatus = $request->payment_status;
                $currentPaidAmount = $request->current_paid_amount ?? 0;

                if ($paymentStatus === \App\Enums\PaymentStatus::PARTIAL->value && $currentPaidAmount >= $grandTotal) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'current_paid_amount' => 'Nominal DP tidak boleh lebih besar atau sama dengan Grand Total. Jika dibayar lunas, silahkan pilih status "Lunas".'
                    ]);
                }

                if ($paymentStatus === \App\Enums\PaymentStatus::PAID->value) {
                    $currentPaidAmount = $grandTotal;
                }

                $invoiceNumber = InvoiceService::generateOfflineSaleInvoiceNumber();

                \App\Models\OfflineSaleInvoice::create([
                    'offline_sale_id' => $offlineSale->id,
                    'invoice_number' => $invoiceNumber,
                    'payment_sequence' => 1,
                    'invoice_type' => $paymentStatus === \App\Enums\PaymentStatus::PAID->value ? \App\Enums\InvoiceType::FULL_PAYMENT : \App\Enums\InvoiceType::DOWN_PAYMENT,
                    'total_amount' => $grandTotal,
                    'previous_paid_amount' => 0,
                    'current_paid_amount' => $currentPaidAmount,
                ]);
            }

            DB::commit();

            return redirect()->route('offline-sales.index')->with('success', 'Penjualan offline berhasil dicatat!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat menyimpan penjualan: ' . $e->getMessage())->withInput();
        }
    }

    public function storeInvoice(Request $request, OfflineSale $offlineSale)
    {
        Gate::authorize('create-offline-sale'); // Assuming create permission is enough

        $request->validate([
            'current_paid_amount' => 'required|numeric|min:1',
        ]);

        try {
            DB::beginTransaction();

            $totalPaidSoFar = $offlineSale->total_paid_so_far;
            $balanceDue = $offlineSale->balance_due;

            if ($balanceDue <= 0) {
                throw new \Exception("Transaksi ini sudah lunas.");
            }

            $currentPaidAmount = $request->current_paid_amount;

            if ($currentPaidAmount != $balanceDue) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'current_paid_amount' => "Pembayaran pelunasan harus tepat sebesar sisa tagihan: Rp " . number_format($balanceDue, 0, ',', '.')
                ]);
            }

            $invoiceNumber = InvoiceService::generateOfflineSaleInvoiceNumber();
            $paymentSequence = $offlineSale->offlineSaleInvoices()->count() + 1;

            \App\Models\OfflineSaleInvoice::create([
                'offline_sale_id' => $offlineSale->id,
                'invoice_number' => $invoiceNumber,
                'payment_sequence' => $paymentSequence,
                'invoice_type' => \App\Enums\InvoiceType::SETTLEMENT,
                'total_amount' => $offlineSale->grand_total,
                'previous_paid_amount' => $totalPaidSoFar,
                'current_paid_amount' => $currentPaidAmount,
            ]);

            $offlineSale->update(['payment_status' => \App\Enums\PaymentStatus::PAID]);

            DB::commit();

            return redirect()->route('offline-sales.show', $offlineSale->id)->with('success', 'Pembayaran berhasil dan transaksi telah lunas!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e;
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat menyimpan pembayaran: ' . $e->getMessage());
        }
    }

    public function show(OfflineSale $offlineSale)
    {
        Gate::authorize('show-offline-sale');

        $offlineSale->load(['customer', 'offlineSaleItems.product', 'offlineSaleInvoices']);

        return view('offline_sales.show', compact('offlineSale'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OfflineSale $offlineSale)
    {
        Gate::authorize('delete-offline-sale');

        try {
            DB::beginTransaction();

            // Delete items explicitly, then delete the sale
            $offlineSale->offlineSaleItems()->delete();
            $offlineSale->delete();

            DB::commit();

            return redirect()->route('offline-sales.index')->with('success', 'Transaksi penjualan offline berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat menghapus penjualan: ' . $e->getMessage());
        }
    }

    /**
     * Download template for importing offline sales.
     */
    public function template()
    {
        Gate::authorize('create-offline-sale');

        return ExcelExportService::download('Template_Import_Penjualan_Offline.xlsx', function ($spreadsheet, $sheet) {
            $headers = [
                'TANGGAL TRANSAKSI (YYYY-MM-DD HH:MM)',
                'NAMA KONSUMEN',
                'NO. HANDPHONE/WHATSAPP KONSUMEN',
                'ALAMAT KONSUMEN',
                'CATATAN',
                'KODE PRODUK',
                'DISCOUNT %',
                'QTY',
                'STATUS PEMBAYARAN (partial/paid)',
                'NOMINAL BAYAR AWAL / DP'
            ];

            $col = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($col . '1', $header);
                $col++;
            }

            ExcelExportService::styleHeader($sheet, 'A1:J1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'J');

            // Format kolom Kode Produk (F) dan No HP (C) sebagai teks murni agar 0 di awal tidak hilang
            $sheet->getStyle('C:C')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);
            $sheet->getStyle('F:F')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT);

            // Sample Data 1: Transaksi Lunas dengan 1 Item
            $sheet->setCellValueExplicit('A2', date('Y-m-d H:i'), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('B2', 'Budi Santoso (Contoh Lunas 1 Item)');
            $sheet->setCellValueExplicit('C2', '081234567890', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('D2', 'Jl. Wastukencana No. 123');
            $sheet->setCellValue('E2', 'Catatan A');
            $sheet->setCellValueExplicit('F2', '01560005', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('G2', 0); // Discount 0%
            $sheet->setCellValue('H2', 2); // QTY
            $sheet->setCellValue('I2', 'paid');
            $sheet->setCellValue('J2', ''); // Kosongkan jika lunas (akan otomatis senilai Grand Total)

            // Sample Data 2: Transaksi DP (Dibayar Sebagian) dengan 2 Item. 
            // Pastikan Tanggal, Nama, HP, Alamat, Catatan, Status, dan Nominal DP SAMA PERSIS di setiap baris item untuk transaksi yang sama.
            $sheet->setCellValueExplicit('A3', date('Y-m-d H:i', strtotime('-1 hour')), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('B3', 'Ani Marlina (Contoh DP 2 Item)');
            $sheet->setCellValueExplicit('C3', '0855555555', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('D3', 'Jl. Braga No. 1');
            $sheet->setCellValue('E3', 'Dikirim besok');
            $sheet->setCellValueExplicit('F3', '12345', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('G3', 0);
            $sheet->setCellValue('H3', 1);
            $sheet->setCellValue('I3', 'partial');
            $sheet->setCellValue('J3', 50000); // Nominal DP (Isi di semua baris item untuk transaksi ini)

            $sheet->setCellValueExplicit('A4', date('Y-m-d H:i', strtotime('-1 hour')), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('B4', 'Ani Marlina (Contoh DP 2 Item)');
            $sheet->setCellValueExplicit('C4', '0855555555', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('D4', 'Jl. Braga No. 1');
            $sheet->setCellValue('E4', 'Dikirim besok');
            $sheet->setCellValueExplicit('F4', '67890', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('G4', 10); // Discount 10%
            $sheet->setCellValue('H4', 3);
            $sheet->setCellValue('I4', 'partial');
            $sheet->setCellValue('J4', 50000); // Nominal DP (Harus sama dengan baris di atasnya)
        });
    }

    /**
     * Import offline sales from Excel.
     */
    public function import(Request $request)
    {
        Gate::authorize('import-offline-sale');

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            $expectedHeaders = [
                'TANGGAL TRANSAKSI (YYYY-MM-DD HH:MM)',
                'NAMA KONSUMEN',
                'NO. HANDPHONE/WHATSAPP KONSUMEN',
                'ALAMAT KONSUMEN',
                'CATATAN',
                'KODE PRODUK',
                'DISCOUNT %',
                'QTY',
                'STATUS PEMBAYARAN (partial/paid)',
                'NOMINAL BAYAR AWAL / DP'
            ];

            $invoiceNumber = InvoiceService::generateOfflineSaleInvoiceNumber();
            $currentOfflineSale = null;
            $grandTotal = 0;
            $currentPaymentStatus = \App\Enums\PaymentStatus::UNPAID;
            $currentPaidAmount = 0;
            $currentTransactionKey = null;

            ExcelImportService::import($request->file('file'), $expectedHeaders, function ($row) use (&$currentOfflineSale, &$grandTotal, &$currentPaymentStatus, &$currentPaidAmount, &$currentTransactionKey) {
                // Skip baris kosong
                if (empty(array_filter($row))) {
                    return ['action' => 'skipped'];
                }

                $tanggal = trim($row[0] ?? '');
                $nama = trim($row[1] ?? '');
                $hp = trim($row[2] ?? '') ?: null;
                $alamat = trim($row[3] ?? '') ?: null;
                $catatan = trim($row[4] ?? '') ?: null;
                $kode = trim($row[5] ?? '');
                $discountPercent = is_numeric(trim($row[6] ?? '')) ? (float) trim($row[6]) : 0;
                $qty = (int) trim($row[7] ?? 0);

                $statusVal = strtolower(trim($row[8] ?? ''));
                $paymentStatus = \App\Enums\PaymentStatus::UNPAID;
                if ($statusVal === \App\Enums\PaymentStatus::PAID->value) {
                    $paymentStatus = \App\Enums\PaymentStatus::PAID;
                } elseif ($statusVal === \App\Enums\PaymentStatus::PARTIAL->value) {
                    $paymentStatus = \App\Enums\PaymentStatus::PARTIAL;
                }
                $paidAmount = is_numeric(trim($row[9] ?? '')) ? (float) trim($row[9]) : 0;

                if (!$tanggal || !$nama || !$kode || $qty <= 0) {
                    throw new \Exception("Ada baris yang memiliki data yang tidak lengkap atau QTY <= 0.");
                }

                $transactionKey = $tanggal . '|' . $nama . '|' . $hp . '|' . $catatan;

                if ($transactionKey !== $currentTransactionKey) {
                    // Simpan grand total dan invoice dari transaksi sebelumnya
                    if ($currentOfflineSale) {
                        $currentOfflineSale->update([
                            'grand_total' => $grandTotal,
                            'payment_status' => $currentPaymentStatus
                        ]);

                        if ($currentPaymentStatus !== \App\Enums\PaymentStatus::UNPAID) {
                            $invoiceAmount = $currentPaymentStatus === \App\Enums\PaymentStatus::PAID ? $grandTotal : $currentPaidAmount;
                            $invoiceType = $currentPaymentStatus === \App\Enums\PaymentStatus::PAID ? \App\Enums\InvoiceType::FULL_PAYMENT : \App\Enums\InvoiceType::DOWN_PAYMENT;
                            $invoiceNumber = InvoiceService::generateOfflineSaleInvoiceNumber();

                            $currentOfflineSale->offlineSaleInvoices()->create([
                                'invoice_number' => $invoiceNumber,
                                'payment_sequence' => 1,
                                'total_amount' => $grandTotal,
                                'previous_paid_amount' => 0,
                                'current_paid_amount' => $invoiceAmount,
                                'invoice_type' => $invoiceType
                            ]);
                        }
                    }

                    // Cari customer berdasarkan no HP atau nama
                    $customer = null;
                    if ($hp) {
                        $customer = Customer::where('phone_number', $hp)->first();
                    }
                    if (!$customer) {
                        $customer = Customer::whereRaw('LOWER(name) = ?', [strtolower($nama)])->first();
                    }

                    if (!$customer) {
                        $customer = Customer::create([
                            'name' => $nama,
                            'phone_number' => $hp,
                            'address' => $alamat,
                        ]);
                    } else if ($alamat && !$customer->address) {
                        // Update address if it was empty
                        $customer->update(['address' => $alamat]);
                    }

                    // Buat transaksi baru
                    $currentOfflineSale = OfflineSale::create([
                        'customer_id' => $customer->id,
                        'customer_name' => $customer->name,
                        'customer_phone_number' => $customer->phone_number,
                        'customer_address' => $alamat,
                        'transaction_date' => $tanggal,
                        'notes' => $catatan,
                        'grand_total' => 0,
                    ]);

                    $currentTransactionKey = $transactionKey;
                    $grandTotal = 0;
                    $currentPaymentStatus = $paymentStatus;
                    $currentPaidAmount = $paidAmount;
                }

                // Cari berdasarkan kode persis, atau abaikan angka 0 di depan jika hilang (masalah format Excel)
                $product = Product::where('code', $kode)
                    ->orWhereRaw("TRIM(LEADING '0' FROM code) = ?", [ltrim($kode, '0')])
                    ->first();

                if (!$product) {
                    throw new \Exception("Produk dengan kode '{$kode}' tidak ditemukan.");
                }

                $price = $product->offline_price ?? 0;

                $currentOfflineSale->offlineSaleItems()->create([
                    'product_id' => $product->id,
                    'price' => $price,
                    'discount_percent' => $discountPercent,
                    'qty' => $qty,
                ]);

                $subtotal = ($price - ($price * ($discountPercent / 100))) * $qty;
                $grandTotal += $subtotal;

                return ['action' => 'imported'];
            });

            // Simpan grand total dan invoice dari transaksi terakhir
            if ($currentOfflineSale) {
                $currentOfflineSale->update([
                    'grand_total' => $grandTotal,
                    'payment_status' => $currentPaymentStatus
                ]);

                if ($currentPaymentStatus !== \App\Enums\PaymentStatus::UNPAID) {
                    $invoiceAmount = $currentPaymentStatus === \App\Enums\PaymentStatus::PAID ? $grandTotal : $currentPaidAmount;
                    $invoiceType = $currentPaymentStatus === \App\Enums\PaymentStatus::PAID ? \App\Enums\InvoiceType::FULL_PAYMENT : \App\Enums\InvoiceType::DOWN_PAYMENT;
                    $invoiceNumber = InvoiceService::generateOfflineSaleInvoiceNumber();

                    $currentOfflineSale->offlineSaleInvoices()->create([
                        'invoice_number' => $invoiceNumber,
                        'payment_sequence' => 1,
                        'total_amount' => $grandTotal,
                        'previous_paid_amount' => 0,
                        'current_paid_amount' => $invoiceAmount,
                        'invoice_type' => $invoiceType
                    ]);
                }
            }

            return redirect()->route('offline-sales.index')->with('success', 'Data penjualan offline berhasil diimpor.');
        } catch (\Exception $e) {
            return redirect()->route('offline-sales.index')->with('error', 'Gagal mengimpor: ' . $e->getMessage());
        }
    }

    /**
     * Export offline sales to Excel.
     */
    public function export(Request $request)
    {
        Gate::authorize('export-offline-sale');

        $query = OfflineSale::with(['offlineSaleItems.product']);

        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(customer_name) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('LOWER(phone_number) LIKE ?', ["%{$search}%"]);
            });
        }

        $sales = $query->latest()->get();

        return ExcelExportService::download('Export_Penjualan_Offline_' . date('Ymd_His') . '.xlsx', function ($spreadsheet, $sheet) use ($sales) {
            $headers = [
                'TANGGAL TRANSAKSI',
                'NAMA KONSUMEN',
                'NO. HANDPHONE/WHATSAPP KONSUMEN',
                'ALAMAT KONSUMEN',
                'CATATAN',
                'KODE PRODUK',
                'NAMA PRODUK',
                'HARGA OFFLINE',
                'DISCOUNT %',
                'QTY',
                'SUBTOTAL',
                'GRAND TOTAL',
                'STATUS PEMBAYARAN',
                'TOTAL DIBAYAR',
                'SISA TAGIHAN'
            ];

            $col = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($col . '1', $header);
                $col++;
            }

            ExcelExportService::styleHeader($sheet, 'A1:O1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'O');

            $rowNum = 2;
            foreach ($sales as $sale) {
                $totalPaidSoFar = $sale->total_paid_so_far;
                $balanceDue = $sale->balance_due;

                // Konversi status Enum ke string yang user-friendly
                $statusString = 'Belum Lunas';
                if ($sale->payment_status === \App\Enums\PaymentStatus::PAID) {
                    $statusString = 'Lunas';
                } elseif ($sale->payment_status === \App\Enums\PaymentStatus::PARTIAL) {
                    $statusString = 'Dibayar Sebagian';
                }

                foreach ($sale->offlineSaleItems as $item) {
                    $sheet->setCellValue('A' . $rowNum, $sale->transaction_date ? $sale->transaction_date->format('Y-m-d H:i') : '');
                    $sheet->setCellValue('B' . $rowNum, $sale->customer_name);
                    $sheet->setCellValueExplicit('C' . $rowNum, $sale->customer_phone_number, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                    $sheet->setCellValue('D' . $rowNum, $sale->customer_address);
                    $sheet->setCellValue('E' . $rowNum, $sale->notes);
                    $sheet->setCellValueExplicit('F' . $rowNum, $item->product ? $item->product->code : '-', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                    $sheet->setCellValue('G' . $rowNum, $item->product ? $item->product->name : '-');
                    $sheet->setCellValue('H' . $rowNum, $item->price);
                    $sheet->setCellValue('I' . $rowNum, $item->discount_percent);
                    $sheet->setCellValue('J' . $rowNum, $item->qty);
                    $sheet->setCellValue('K' . $rowNum, $item->subtotal);

                    // Tambahan kolom rekap pembayaran
                    $sheet->setCellValue('L' . $rowNum, $sale->grand_total);
                    $sheet->setCellValue('M' . $rowNum, $statusString);
                    $sheet->setCellValue('N' . $rowNum, $totalPaidSoFar);
                    $sheet->setCellValue('O' . $rowNum, $balanceDue);

                    $rowNum++;
                }
            }
        });
    }

    /**
     * Download PDF invoice.
     */
    public function downloadPdf(\App\Models\OfflineSale $offlineSale, \App\Models\OfflineSaleInvoice $invoice)
    {
        Gate::authorize('show-offline-sale');

        // Verify the invoice belongs to the offline sale
        if ($invoice->offline_sale_id !== $offlineSale->id) {
            abort(404);
        }

        $offlineSale->load(['customer', 'offlineSaleItems.product']);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('offline_sales.pdf', compact('offlineSale', 'invoice'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Invoice_' . $invoice->invoice_number . '.pdf');
    }
}
