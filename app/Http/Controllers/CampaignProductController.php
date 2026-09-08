<?php

namespace App\Http\Controllers;

use App\Services\ExcelExportService;
use App\Services\ExcelImportService;
use App\Models\Campaign;
use App\Models\CampaignProduct;
use App\Models\MarketplaceProductMapping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;

class CampaignProductController extends Controller
{
    public function store(Request $request, Campaign $campaign)
    {
        Gate::authorize('edit-campaign');

        $validated = $request->validate([
            'products' => 'required|array|min:1',
            'products.*.marketplace_product_mapping_id' => 'required|exists:marketplace_product_mappings,id',
            'products.*.discount_percent' => 'required|numeric|min:0|max:100',
            'products.*.promo_stock' => 'required|integer|min:0',
            'products.*.max_purchase' => 'required|integer|min:0',
        ]);

        $productIds = collect($validated['products'])->pluck('marketplace_product_mapping_id')->toArray();
        $mappings = MarketplaceProductMapping::whereIn('id', $productIds)->get()->keyBy('id');

        // Ambil ID mapping yang sudah ada di campaign ini
        $existingProductIds = CampaignProduct::where('campaign_id', $campaign->id)
            ->whereIn('marketplace_product_mapping_id', $productIds)
            ->pluck('marketplace_product_mapping_id')
            ->toArray();

        // Ambil ID campaign yang overlap waktunya di channel yang sama
        $overlappingCampaignIds = Campaign::where('marketplace_store_channel_id', $campaign->marketplace_store_channel_id)
            ->where('id', '!=', $campaign->id)
            ->where('start_date', '<=', $campaign->end_date)
            ->where('end_date', '>=', $campaign->start_date)
            ->pluck('id');

        // Ambil ID mapping yang bertabrakan di campaign lain
        $overlappingMappings = [];
        if ($overlappingCampaignIds->isNotEmpty()) {
            $overlappingMappings = CampaignProduct::with('campaign:id,name')
                ->whereIn('campaign_id', $overlappingCampaignIds)
                ->whereIn('marketplace_product_mapping_id', $productIds)
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->marketplace_product_mapping_id => $item->campaign->name];
                })
                ->toArray();
        }

        $insertData = [];
        $now = now();
        $addedCount = 0;
        $duplicateCount = 0;
        $overlapCount = 0;
        $overlapCampaignNames = [];

        foreach ($validated['products'] as $productData) {
            $mappingId = $productData['marketplace_product_mapping_id'];

            // Skip jika sudah ada di campaign ini
            if (in_array($mappingId, $existingProductIds)) {
                $duplicateCount++;
                continue;
            }

            // Skip jika bertabrakan dengan campaign lain
            if (isset($overlappingMappings[$mappingId])) {
                $overlapCount++;
                $overlapCampaignNames[] = $overlappingMappings[$mappingId];
                continue;
            }

            $mapping = $mappings->get($mappingId);

            if ($mapping) {
                $insertData[] = [
                    'id' => Str::uuid()->toString(),
                    'campaign_id' => $campaign->id,
                    'marketplace_product_mapping_id' => $mappingId,
                    'initial_normal_price' => $mapping->mp_normal_price ?? 0,
                    'discount_percent' => $productData['discount_percent'],
                    'promo_price' => round($mapping->mp_normal_price - ($mapping->mp_normal_price * ($productData['discount_percent'] / 100))),
                    'promo_stock' => $productData['promo_stock'],
                    'max_purchase' => $productData['max_purchase'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                $addedCount++;
            }
        }

        if (!empty($insertData)) {
            // Batch insert for performance optimization
            CampaignProduct::insert($insertData);
        }

        $message = "{$addedCount} produk berhasil ditambahkan ke event promo.";
        if ($duplicateCount > 0) {
            $message .= " ({$duplicateCount} produk diabaikan karena sudah ada di campaign ini).";
        }
        if ($overlapCount > 0) {
            $uniqueNames = implode(', ', array_unique($overlapCampaignNames));
            $message .= " ({$overlapCount} produk diabaikan karena jadwal bertabrakan dengan campaign: {$uniqueNames}).";
        }

        if ($addedCount > 0) {
            return redirect()->route('campaigns.show', $campaign->id)
                ->with('success', $message);
        } else {
            return redirect()->route('campaigns.show', $campaign->id)
                ->with('error', $message);
        }
    }

    public function update(Request $request, Campaign $campaign, CampaignProduct $campaignProduct)
    {
        Gate::authorize('edit-campaign');

        $validated = $request->validate([
            'discount_percent' => 'required|numeric|min:0|max:100',
            'promo_stock' => 'required|integer|min:0',
            'max_purchase' => 'required|integer|min:0',
        ]);

        $promoPrice = round($campaignProduct->initial_normal_price - ($campaignProduct->initial_normal_price * ($validated['discount_percent'] / 100)));
        $validated['promo_price'] = $promoPrice;

        $campaignProduct->update($validated);

        return response()->json(['success' => true, 'message' => 'Detail produk berhasil diperbarui.']);
    }

    public function destroy(Campaign $campaign, CampaignProduct $campaignProduct)
    {
        Gate::authorize('edit-campaign');

        $campaignProduct->delete();

        return redirect()->route('campaigns.show', $campaign->id)
            ->with('success', 'Produk berhasil dihapus dari campaign.');
    }

    public function bulkDelete(Request $request, Campaign $campaign)
    {
        Gate::authorize('edit-campaign');

        $ids = $request->input('ids');
        if (empty($ids)) {
            return redirect()->route('campaigns.show', $campaign->id)
                ->with('error', 'Tidak ada data yang dipilih untuk dihapus.');
        }

        CampaignProduct::whereIn('id', $ids)->delete();

        return redirect()->route('campaigns.show', $campaign->id)
            ->with('success', count($ids) . ' produk berhasil dihapus dari campaign.');
    }

    public function template(Campaign $campaign)
    {
        Gate::authorize('edit-campaign');

        $mappings = MarketplaceProductMapping::where('marketplace_store_channel_id', $campaign->marketplace_store_channel_id)
            ->get();

        return ExcelExportService::download('Template_Campaign_Products_' . Str::slug($campaign->name) . '.xlsx', function ($spreadsheet, $sheet) use ($mappings) {
            // Header
            $headers = ['Kode MP', 'Kode Variasi MP', 'Harga Promo', 'Stok Promo', 'Maks Pembelian'];
            $column = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($column . '1', $header);
                $column++;
            }

            ExcelExportService::styleHeader($sheet, 'A1:E1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'E');

            // Data
            $row = 2;
            foreach ($mappings as $mapping) {
                $sheet->setCellValue('A' . $row, $mapping->mp_product_code);
                $sheet->setCellValue('B' . $row, $mapping->mp_variation_code);
                $sheet->setCellValue('C' . $row, ''); // Harga Promo
                $sheet->setCellValue('D' . $row, ''); // Stok Promo
                $sheet->setCellValue('E' . $row, ''); // Maks Pembelian
                $row++;
            }
        });
    }

    public function export(Campaign $campaign)
    {
        Gate::authorize('export-campaign');

        $campaignProducts = CampaignProduct::where('campaign_id', $campaign->id)
            ->with('marketplaceProductMapping')
            ->get();

        return ExcelExportService::download('Export_Campaign_Products_' . Str::slug($campaign->name) . '.xlsx', function ($spreadsheet, $sheet) use ($campaignProducts) {
            // Header
            $headers = ['Kode MP', 'Kode Variasi MP', 'SKU Marketplace', 'Kode Master', 'Nama Produk', 'Harga Normal', 'Diskon (%)', 'Harga Promo', 'HPP Marketplace', 'Margin (%)', 'Stok Promo', 'Maks Pembelian'];
            $column = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($column . '1', $header);
                $column++;
            }

            ExcelExportService::styleHeader($sheet, 'A1:L1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'L');

            // Data
            $row = 2;
            foreach ($campaignProducts as $cp) {
                $mapping = $cp->marketplaceProductMapping;
                $product = $mapping ? $mapping->product : null;

                $totalHpp = 0;
                if ($mapping && $product) {
                    $totalHpp = ($product->marketplace_cost * $mapping->bundling_qty) + $mapping->admin_fee + $mapping->add_cost;
                }

                $promoPrice = $cp->promo_price;
                $margin = $promoPrice > 0 ? (($promoPrice - $totalHpp) / $promoPrice) * 100 : 0;

                $sheet->setCellValue('A' . $row, $mapping ? $mapping->mp_product_code : '');
                $sheet->setCellValue('B' . $row, $mapping ? $mapping->mp_variation_code : '');
                $sheet->setCellValue('C' . $row, $mapping ? $mapping->mp_sku : '');
                $sheet->setCellValue('D' . $row, $product ? $product->code : '');
                $sheet->setCellValue('E' . $row, $mapping ? ($mapping->mp_product_name . ($mapping->mp_variation_name ? ' - ' . $mapping->mp_variation_name : '')) : '');
                $sheet->setCellValue('F' . $row, $cp->initial_normal_price);
                $sheet->setCellValue('G' . $row, $cp->discount_percent);
                $sheet->setCellValue('H' . $row, $promoPrice);
                $sheet->setCellValue('I' . $row, $totalHpp);
                $sheet->setCellValue('J' . $row, round($margin, 2));
                $sheet->setCellValue('K' . $row, $cp->promo_stock);
                $sheet->setCellValue('L' . $row, $cp->max_purchase);
                $row++;
            }
        });
    }

    public function import(Request $request, Campaign $campaign)
    {
        Gate::authorize('import-campaign');

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:10240'
        ]);

        try {
            $expectedHeaders = [
                'Kode MP',
                'Kode Variasi MP',
                'Harga Promo',
                'Stok Promo',
                'Maks Pembelian'
            ];

            $now = now();
            $notFoundCount = 0;
            $channelId = $campaign->marketplace_store_channel_id;

            $overlappingCampaignIds = Campaign::where('marketplace_store_channel_id', $channelId)
                ->where('id', '!=', $campaign->id)
                ->where('start_date', '<=', $campaign->end_date)
                ->where('end_date', '>=', $campaign->start_date)
                ->pluck('id');

            $stats = ExcelImportService::import($request->file('file'), $expectedHeaders, function ($row) use ($campaign, $channelId, $now, $overlappingCampaignIds) {
                $mpProductCode = trim($row[0] ?? '');
                $mpVariationCode = trim($row[1] ?? '');

                $promoPrice = is_numeric($row[2] ?? null) ? (float) $row[2] : null;
                $promoStock = is_numeric($row[3] ?? null) ? (int) $row[3] : null;
                $maxPurchase = is_numeric($row[4] ?? null) ? (int) $row[4] : null;

                // Skip entirely empty rows (often occurs at the end of Excel files)
                if ($mpProductCode === '' && $mpVariationCode === '' && $promoPrice === null && $promoStock === null && $maxPurchase === null) {
                    return ['action' => 'skipped'];
                }

                // Validation: Mandatory identifiers
                if ($mpProductCode === '' || $mpVariationCode === '') {
                    throw new \Exception("Kode MP dan Kode Variasi MP wajib diisi pada baris Excel.");
                }

                // Skip rows where no update data is provided
                if ($promoPrice === null && $promoStock === null && $maxPurchase === null) {
                    return ['action' => 'skipped'];
                }

                $mapping = MarketplaceProductMapping::where('marketplace_store_channel_id', $channelId)
                    ->where('mp_product_code', $mpProductCode)
                    ->where('mp_variation_code', $mpVariationCode)
                    ->first();

                if (!$mapping) {
                    throw new \Exception("Produk dengan Kode MP '{$mpProductCode}' dan Kode Variasi '{$mpVariationCode}' tidak ditemukan di channel ini.");
                }

                if ($overlappingCampaignIds->isNotEmpty()) {
                    $overlap = CampaignProduct::with('campaign:id,name')
                        ->whereIn('campaign_id', $overlappingCampaignIds)
                        ->where('marketplace_product_mapping_id', $mapping->id)
                        ->first();

                    if ($overlap) {
                        $overlapCampaignName = $overlap->campaign->name;
                        throw new \Exception("Gagal: Produk dengan Kode MP '{$mpProductCode}' sudah terdaftar di Campaign '{$overlapCampaignName}' yang waktunya bersamaan.");
                    }
                }

                $existing = CampaignProduct::where('campaign_id', $campaign->id)
                    ->where('marketplace_product_mapping_id', $mapping->id)
                    ->first();

                $discountPercent = null;
                if ($promoPrice !== null) {
                    if ($mapping->mp_normal_price > 0) {
                        $discountPercent = round((($mapping->mp_normal_price - $promoPrice) / $mapping->mp_normal_price) * 100, 2);
                    } else {
                        $discountPercent = 0;
                    }
                }

                if ($existing) {
                    $existing->update([
                        'discount_percent' => $discountPercent ?? $existing->discount_percent,
                        'promo_price' => $promoPrice ?? $existing->promo_price,
                        'promo_stock' => $promoStock ?? $existing->promo_stock,
                        'max_purchase' => $maxPurchase ?? $existing->max_purchase,
                    ]);
                    return ['action' => 'updated'];
                } else {
                    CampaignProduct::create([
                        'id' => Str::uuid()->toString(),
                        'campaign_id' => $campaign->id,
                        'marketplace_product_mapping_id' => $mapping->id,
                        'initial_normal_price' => $mapping->mp_normal_price ?? 0,
                        'discount_percent' => $discountPercent ?? 0,
                        'promo_price' => $promoPrice ?? 0,
                        'promo_stock' => $promoStock ?? 0,
                        'max_purchase' => $maxPurchase ?? 0,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    return ['action' => 'imported'];
                }
            });

            $addedCount = $stats['imported'] ?? 0;
            $updatedCount = $stats['updated'] ?? 0;

            $message = "Import selesai. {$addedCount} produk baru ditambahkan, {$updatedCount} produk diupdate.";
            if ($notFoundCount > 0) {
                $message .= " ({$notFoundCount} produk tidak ditemukan di channel ini).";
            }

            return redirect()->route('campaigns.show', $campaign->id)->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengimport data: ' . $e->getMessage());
        }
    }
}
