<?php

namespace App\Http\Controllers;

use App\Enums\OnlineSaleStatus;
use App\Services\ExcelExportService;
use App\Models\OnlineSale;
use App\Models\OnlineSaleItem;
use App\Models\MarketplaceStoreChannel;
use App\Models\MarketplaceProductMapping;
use App\Traits\ParsesNumericValues;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\Services\ExcelImportService;
use Carbon\Carbon;

class OnlineSaleController extends Controller
{
    use ParsesNumericValues;

    public function index(Request $request)
    {
        Gate::authorize('show-online-sale');

        $query = OnlineSale::with('marketplaceStoreChannel');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('receipt_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('channel')) {
            $query->where('marketplace_store_channel_id', $request->channel);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Previous Period Query for Comparison
        $prevQuery = OnlineSale::query();
        if ($request->filled('search')) {
            $search = $request->search;
            $prevQuery->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('receipt_number', 'like', "%{$search}%");
            });
        }
        if ($request->filled('channel')) {
            $prevQuery->where('marketplace_store_channel_id', $request->channel);
        }
        if ($request->filled('status')) {
            $prevQuery->where('status', $request->status);
        }

        $hasComparison = false;
        $prevPeriodLabel = '';
        $prevTotalOrders = 0;
        $prevTotalRevenue = 0;
        $prevAvgOrderValue = 0;
        $prevTotalReturnCancel = 0;
        $ordersChange = 0;
        $revenueChange = 0;
        $aovChange = 0;
        $returnCancelChange = 0;

        // Period Filter
        if ($request->filled('date_from')) {
            $hasComparison = true;
            $dateFrom = Carbon::parse($request->date_from);
            $dateTo = $request->filled('date_to') ? Carbon::parse($request->date_to) : Carbon::today();

            $query->whereDate('payment_time', '>=', $dateFrom)
                ->whereDate('payment_time', '<=', $dateTo);

            $diffInDays = $dateFrom->diffInDays($dateTo) + 1;
            $prevDateTo = $dateFrom->copy()->subDay();
            $prevDateFrom = $prevDateTo->copy()->subDays($diffInDays - 1);

            $prevQuery->whereDate('payment_time', '>=', $prevDateFrom)
                ->whereDate('payment_time', '<=', $prevDateTo);

            $prevPeriodLabel = 'periode sblmnya';
        } elseif ($request->input('period', 'all') !== 'all') {
            $period = $request->input('period');
            if ($period === 'today') {
                $hasComparison = true;
                $query->whereDate('payment_time', today());
                $prevQuery->whereDate('payment_time', today()->subDay());
                $prevPeriodLabel = 'kemarin';
            } elseif ($period === 'month') {
                $hasComparison = true;
                $query->whereMonth('payment_time', now()->month)->whereYear('payment_time', now()->year);
                $prevQuery->whereMonth('payment_time', now()->subMonth()->month)->whereYear('payment_time', now()->subMonth()->year);
                $prevPeriodLabel = 'bulan lalu';
            } elseif ($period === 'year') {
                $hasComparison = true;
                $query->whereYear('payment_time', now()->year);
                $prevQuery->whereYear('payment_time', now()->subYear()->year);
                $prevPeriodLabel = 'tahun lalu';
            }
        }

        // Sorting
        $sortField = $request->input('sort', 'order_number');
        $sortDirection = $request->input('direction', 'desc');

        $allowedSorts = [
            'order_number',
            'payment_time',
            'status',
            'total_amount'
        ];

        $query->sortable($sortField, $sortDirection, $allowedSorts, 'order_number', 'desc');

        // Calculate Statistics
        $totalOrders = (clone $query)->count();
        $totalRevenue = (clone $query)->sum('total_amount');
        $avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        // Count cancelled or returned orders
        $totalReturnCancel = (clone $query)->whereIn('status', [
            \App\Enums\OnlineSaleStatus::RETURNED,
            \App\Enums\OnlineSaleStatus::CANCELLED
        ])->count();

        // Calculate Previous Statistics if comparison is enabled
        if ($hasComparison) {
            $prevTotalOrders = (clone $prevQuery)->count();
            $prevTotalRevenue = (clone $prevQuery)->sum('total_amount');
            $prevAvgOrderValue = $prevTotalOrders > 0 ? $prevTotalRevenue / $prevTotalOrders : 0;
            $prevTotalReturnCancel = (clone $prevQuery)->whereIn('status', [
                \App\Enums\OnlineSaleStatus::RETURNED,
                \App\Enums\OnlineSaleStatus::CANCELLED
            ])->count();

            $ordersChange = $prevTotalOrders > 0
                ? round((($totalOrders - $prevTotalOrders) / $prevTotalOrders) * 100, 1)
                : ($totalOrders > 0 ? 100 : 0);

            $revenueChange = $prevTotalRevenue > 0
                ? round((($totalRevenue - $prevTotalRevenue) / $prevTotalRevenue) * 100, 1)
                : ($totalRevenue > 0 ? 100 : 0);

            $aovChange = $prevAvgOrderValue > 0
                ? round((($avgOrderValue - $prevAvgOrderValue) / $prevAvgOrderValue) * 100, 1)
                : ($avgOrderValue > 0 ? 100 : 0);

            $returnCancelChange = $prevTotalReturnCancel > 0
                ? round((($totalReturnCancel - $prevTotalReturnCancel) / $prevTotalReturnCancel) * 100, 1)
                : ($totalReturnCancel > 0 ? 100 : 0);
        }

        // Chart Data Extraction (Grouped by date, sorted ascending)
        $chartData = (clone $query)
            ->selectRaw('DATE(payment_time) as date, COUNT(id) as total_orders, SUM(total_amount) as total_revenue')
            ->whereNotNull('payment_time')
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        $chartLabels = $chartData->map(fn($item) => \Carbon\Carbon::parse($item->date)->format('d M y'))->toArray();
        $chartOrdersData = $chartData->pluck('total_orders')->toArray();
        $chartRevenueData = $chartData->pluck('total_revenue')->toArray();

        // Calculate Top and Bottom Products
        $baseItemsQuery = DB::table('online_sale_items')
            ->join('online_sales', 'online_sales.id', '=', 'online_sale_items.online_sale_id')
            ->selectRaw('online_sale_items.mp_product_name, SUM(online_sale_items.qty - online_sale_items.cancelled_qty - online_sale_items.returned_qty) as total_sold');

        // Apply filters for Top/Bottom Products
        if ($request->filled('channel')) {
            $baseItemsQuery->where('online_sales.marketplace_store_channel_id', $request->channel);
        }
        if ($request->filled('status')) {
            $baseItemsQuery->where('online_sales.status', $request->status);
        }
        if ($request->filled('date_from')) {
            $dateFrom = Carbon::parse($request->date_from);
            $dateTo = $request->filled('date_to') ? Carbon::parse($request->date_to) : Carbon::today();
            $baseItemsQuery->whereDate('online_sales.payment_time', '>=', $dateFrom)
                ->whereDate('online_sales.payment_time', '<=', $dateTo);
        } elseif ($request->input('period', 'all') !== 'all') {
            $period = $request->input('period');
            if ($period === 'today') {
                $baseItemsQuery->whereDate('online_sales.payment_time', today());
            } elseif ($period === 'month') {
                $baseItemsQuery->whereMonth('online_sales.payment_time', now()->month)->whereYear('online_sales.payment_time', now()->year);
            } elseif ($period === 'year') {
                $baseItemsQuery->whereYear('online_sales.payment_time', now()->year);
            }
        }

        $baseItemsQuery->groupBy('online_sale_items.mp_product_name');

        $bestSellingProducts = (clone $baseItemsQuery)
            ->having('total_sold', '>', 0)
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        $leastSellingProducts = (clone $baseItemsQuery)
            ->having('total_sold', '>', 0)
            ->orderBy('total_sold', 'asc')
            ->limit(5)
            ->get();

        $perPage = $request->input('per_page', 10);
        $onlineSales = $query->paginate($perPage)->withQueryString();
        $channels = MarketplaceStoreChannel::orderBy('store_name')->get();
        $statuses = \App\Enums\OnlineSaleStatus::cases();

        return view('online-sales.index', compact(
            'onlineSales',
            'channels',
            'statuses',
            'sortField',
            'sortDirection',
            'totalOrders',
            'totalRevenue',
            'avgOrderValue',
            'totalReturnCancel',
            'hasComparison',
            'prevPeriodLabel',
            'prevTotalOrders',
            'prevTotalRevenue',
            'prevAvgOrderValue',
            'prevTotalReturnCancel',
            'ordersChange',
            'revenueChange',
            'aovChange',
            'returnCancelChange',
            'chartLabels',
            'chartOrdersData',
            'chartRevenueData',
            'bestSellingProducts',
            'leastSellingProducts'
        ));
    }

    public function show(OnlineSale $onlineSale)
    {
        Gate::authorize('show-online-sale');

        $onlineSale->load(['marketplaceStoreChannel', 'items']);
        return view('online-sales.show', compact('onlineSale'));
    }

    public function returns(Request $request)
    {
        Gate::authorize('show-online-sale');

        $query = OnlineSaleItem::with(['onlineSale.marketplaceStoreChannel'])
            ->where(function ($q) {
                $q->where('cancelled_qty', '>', 0)
                    ->orWhere('returned_qty', '>', 0);
            });

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('mp_product_name', 'like', "%{$search}%")
                    ->orWhere('sku_ref', 'like', "%{$search}%")
                    ->orWhereHas('onlineSale', function ($q2) use ($search) {
                        $q2->where('order_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('type')) {
            if ($request->type === 'batal') {
                $query->where('cancelled_qty', '>', 0);
            } elseif ($request->type === 'retur') {
                $query->where('returned_qty', '>', 0);
            }
        }

        // Sorting
        $sortField = $request->input('sort', 'created_at');
        $sortDirection = $request->input('direction', 'desc');

        $allowedSorts = [
            'mp_product_name',
            'sku_ref',
            'price',
            'qty',
            'created_at'
        ];

        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortDirection === 'asc' ? 'asc' : 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $perPage = $request->input('per_page', 10);
        $returnItems = $query->paginate($perPage)->withQueryString();

        return view('online-sales.returns', compact('returnItems', 'sortField', 'sortDirection'));
    }

    public function template()
    {
        Gate::authorize('create-online-sale');

        return ExcelExportService::download('Template_Online_Sales.xlsx', function ($spreadsheet, $sheet) {
            $headers = [
                'A1' => 'NO. PESANAN (WAJIB)',
                'B1' => 'WAKTU PEMBAYARAN',
                'C1' => 'STATUS PESANAN (WAJIB)',
                'D1' => 'JASA KIRIM',
                'E1' => 'NO. RESI',
                'F1' => 'SKU REFERENSI',
                'G1' => 'NAMA PRODUK MP',
                'H1' => 'NAMA VARIASI',
                'I1' => 'HARGA SATUAN (WAJIB)',
                'J1' => 'KUANTITAS (WAJIB)',
                'K1' => 'SUBTOTAL',
                'L1' => 'QTY BATAL',
                'M1' => 'QTY RETUR'
            ];

            foreach ($headers as $cell => $text) {
                $sheet->setCellValue($cell, $text);
            }

            // Dropdown Validation for STATUS PESANAN (C2 to C1048576)
            $validation = $sheet->getDataValidation('C2:C1048576');
            $validation->setType(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::TYPE_LIST);
            $validation->setErrorStyle(\PhpOffice\PhpSpreadsheet\Cell\DataValidation::STYLE_INFORMATION);
            $validation->setAllowBlank(false);
            $validation->setShowInputMessage(true);
            $validation->setShowErrorMessage(true);
            $validation->setShowDropDown(true);
            $validation->setErrorTitle('Input tidak valid');
            $validation->setError('Status pesanan harus sesuai daftar: Belum Bayar, Dikemas, Dikirim, Diterima, Selesai, Selesai Sebagian, Pengembalian, Batal');
            $validation->setPromptTitle('Status Pesanan');
            $validation->setPrompt('Pilih salah satu status dari dropdown (Belum Bayar, Dikemas, dll).');
            $validation->setFormula1('"Belum Bayar,Dikemas,Dikirim,Diterima,Selesai,Selesai Sebagian,Pengembalian,Batal"');

            ExcelExportService::styleHeader($sheet, 'A1:M1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'M');

            // Example row 1 (Order 1, Item 1)
            $sheet->setCellValue('A2', '240826XXXXX1');
            $sheet->setCellValue('B2', '2026-08-26 14:30');
            $sheet->setCellValue('C2', 'Selesai');
            $sheet->setCellValue('D2', 'J&T Express');
            $sheet->setCellValue('E2', 'JP1234567890');
            $sheet->setCellValue('F2', 'SKU-001');
            $sheet->setCellValue('G2', 'Produk Contoh 1');
            $sheet->setCellValue('H2', 'Merah');
            $sheet->setCellValue('I2', '50000');
            $sheet->setCellValue('J2', '1');
            $sheet->setCellValue('K2', '50000');
            $sheet->setCellValue('L2', '0');
            $sheet->setCellValue('M2', '0');

            // Example row 2 (Order 1, Item 2)
            $sheet->setCellValue('A3', '240826XXXXX1');
            $sheet->setCellValue('B3', '2026-08-26 14:30');
            $sheet->setCellValue('C3', 'Selesai Sebagian');
            $sheet->setCellValue('D3', 'J&T Express');
            $sheet->setCellValue('E3', 'JP1234567890');
            $sheet->setCellValue('F3', 'SKU-002');
            $sheet->setCellValue('G3', 'Produk Contoh 2');
            $sheet->setCellValue('H3', 'Biru');
            $sheet->setCellValue('I3', '100000');
            $sheet->setCellValue('J3', '2');
            $sheet->setCellValue('K3', '100000');
            $sheet->setCellValue('L3', '0');
            $sheet->setCellValue('M3', '1');
        });
    }

    public function export(Request $request)
    {
        Gate::authorize('export-online-sale');

        $query = OnlineSale::with(['marketplaceStoreChannel', 'items']);

        if ($request->filled('channel')) {
            $query->where('marketplace_store_channel_id', $request->channel);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sales = $query->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        return ExcelExportService::download('Export_Online_Sales_' . date('YmdHis') . '.xlsx', function ($spreadsheet, $sheet) use ($sales) {
            $headers = [
                'A1' => 'NAMA CHANNEL (WAJIB)',
                'B1' => 'NO. PESANAN (WAJIB)',
                'C1' => 'WAKTU PEMBAYARAN',
                'D1' => 'STATUS PESANAN (WAJIB)',
                'E1' => 'JASA KIRIM',
                'F1' => 'NO. RESI',
                'G1' => 'TOTAL PEMBAYARAN',
                'H1' => 'SKU REFERENSI',
                'I1' => 'NAMA PRODUK MP',
                'J1' => 'NAMA VARIASI',
                'K1' => 'HARGA SATUAN (WAJIB)',
                'L1' => 'KUANTITAS (WAJIB)',
                'M1' => 'SUBTOTAL',
                'N1' => 'QTY BATAL',
                'O1' => 'ALASAN BATAL',
                'P1' => 'QTY RETUR',
                'Q1' => 'ALASAN RETUR'
            ];

            foreach ($headers as $cell => $text) {
                $sheet->setCellValue($cell, $text);
            }

            ExcelExportService::styleHeader($sheet, 'A1:Q1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'Q');

            $row = 2;
            foreach ($sales as $sale) {
                $channelStr = $sale->marketplaceStoreChannel ? $sale->marketplaceStoreChannel->store_name . ' ' . $sale->marketplaceStoreChannel->marketplace_name : '';

                foreach ($sale->items as $item) {
                    $sheet->setCellValue('A' . $row, $channelStr);
                    $sheet->setCellValue('B' . $row, $sale->order_number);
                    $sheet->setCellValue('C' . $row, $sale->payment_time ? $sale->payment_time->format('Y-m-d H:i') : '');
                    $sheet->setCellValue('D' . $row, $sale->status->label());
                    $sheet->setCellValue('E' . $row, $sale->shipping_provider);
                    $sheet->setCellValue('F' . $row, $sale->receipt_number);
                    $sheet->setCellValue('G' . $row, $sale->total_amount);
                    $sheet->setCellValue('H' . $row, $item->sku_ref);
                    $sheet->setCellValue('I' . $row, $item->mp_product_name);
                    $sheet->setCellValue('J' . $row, $item->mp_variation_name);
                    $sheet->setCellValue('K' . $row, $item->price);
                    $sheet->setCellValue('L' . $row, $item->qty);
                    $sheet->setCellValue('M' . $row, $item->subtotal);
                    $sheet->setCellValue('N' . $row, $item->cancelled_qty);
                    $sheet->setCellValue('O' . $row, $item->cancel_reason);
                    $sheet->setCellValue('P' . $row, $item->returned_qty);
                    $sheet->setCellValue('Q' . $row, $item->return_reason);
                    $row++;
                }
            }
        });
    }

    public function import(Request $request)
    {
        Gate::authorize('import-online-sale');

        $request->validate([
            'marketplace_store_channel_id' => 'required|exists:marketplace_store_channels,id',
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240'
        ]);

        try {
            $expectedHeaders = [
                'NO. PESANAN (WAJIB)',
                'WAKTU PEMBAYARAN',
                'STATUS PESANAN (WAJIB)',
                'JASA KIRIM',
                'NO. RESI',
                'SKU REFERENSI',
                'NAMA PRODUK MP',
                'NAMA VARIASI',
                'HARGA SATUAN (WAJIB)',
                'KUANTITAS (WAJIB)',
                'SUBTOTAL',
                'QTY BATAL',
                'QTY RETUR'
            ];

            $channel = MarketplaceStoreChannel::findOrFail($request->marketplace_store_channel_id);

            $processedOrders = []; // Array of processed Order Numbers to their models
            $addedOrders = 0;
            $updatedOrders = 0;
            $addedItems = 0;

            ExcelImportService::import($request->file('file'), $expectedHeaders, function ($row) use ($channel, &$processedOrders, &$addedOrders, &$updatedOrders, &$addedItems) {
                $orderNumber = trim($row[0] ?? '');
                if (empty($orderNumber)) return ['action' => 'skipped'];

                $paymentTimeStr = trim($row[1] ?? '');
                $statusStr = trim($row[2] ?? '');
                $shippingProvider = trim($row[3] ?? '');
                $receiptNumber = trim($row[4] ?? '');

                $statusEnum = \App\Enums\OnlineSaleStatus::fromLabel($statusStr);
                if (!$statusEnum) {
                    throw new \Exception("Status pesanan '{$statusStr}' tidak valid.");
                }

                $paymentTime = null;
                if (!empty($paymentTimeStr)) {
                    try {
                        $paymentTime = Carbon::parse($paymentTimeStr);
                    } catch (\Exception $e) {
                        $paymentTime = null;
                    }
                }

                if (!isset($processedOrders[$orderNumber])) {
                    $sale = OnlineSale::where('marketplace_store_channel_id', $channel->id)
                        ->where('order_number', $orderNumber)->first();

                    if ($sale) {
                        $sale->items()->delete();
                        $sale->update([
                            'status' => $statusEnum,
                            'payment_time' => $paymentTime ?: $sale->payment_time,
                            'total_amount' => 0, // Reset, will accumulate
                            'shipping_provider' => $shippingProvider ?: $sale->shipping_provider,
                            'receipt_number' => $receiptNumber ?: $sale->receipt_number,
                        ]);
                        $updatedOrders++;
                    } else {
                        $sale = OnlineSale::create([
                            'marketplace_store_channel_id' => $channel->id,
                            'order_number' => $orderNumber,
                            'status' => $statusEnum,
                            'payment_time' => $paymentTime,
                            'total_amount' => 0,
                            'shipping_provider' => $shippingProvider,
                            'receipt_number' => $receiptNumber
                        ]);
                        $addedOrders++;
                    }
                    $processedOrders[$orderNumber] = clone $sale;
                }

                $sale = $processedOrders[$orderNumber];

                $skuRef = trim($row[5] ?? '') ?: null;
                $mpProductName = trim($row[6] ?? '');

                if (empty($mpProductName) && empty($skuRef)) return ['action' => 'skipped'];

                $mpVariationName = trim($row[7] ?? '') ?: null;
                $price = $this->parseNumericValue($row[8] ?? '0');
                $qty = intval(trim($row[9] ?? '0'));
                $cancelledQty = intval(trim($row[11] ?? '0'));
                $returnedQty = intval(trim($row[12] ?? '0'));

                $validQty = max(0, $qty - $cancelledQty - $returnedQty);
                $subtotal = $validQty * $price;

                $sale->items()->create([
                    'mp_product_name' => $mpProductName ?: 'Produk Tidak Diketahui',
                    'mp_variation_name' => $mpVariationName,
                    'sku_ref' => $skuRef,
                    'qty' => $qty,
                    'cancelled_qty' => $cancelledQty,
                    'returned_qty' => $returnedQty,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ]);

                $sale->increment('total_amount', $subtotal);
                $addedItems++;

                return ['action' => 'imported'];
            });

            $message = "Import selesai. {$addedOrders} pesanan baru, {$updatedOrders} pesanan diupdate (Total {$addedItems} item).";

            return redirect()->route('online-sales.index')->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengimport data: ' . $e->getMessage());
        }
    }
    public function updateItemReason(Request $request, string $id)
    {
        Gate::authorize('edit-online-sale');

        $request->validate([
            'cancel_reason' => 'nullable|string|max:255',
            'return_reason' => 'nullable|string|max:255'
        ]);

        $item = OnlineSaleItem::findOrFail($id);

        $item->update([
            'cancel_reason' => ($request->has('cancel_reason') && empty($item->cancel_reason)) ? $request->cancel_reason : $item->cancel_reason,
            'return_reason' => ($request->has('return_reason') && empty($item->return_reason)) ? $request->return_reason : $item->return_reason
        ]);

        return back()->with('success', 'Alasan berhasil diperbarui.');
    }
}
