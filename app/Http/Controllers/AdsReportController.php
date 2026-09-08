<?php

namespace App\Http\Controllers;

use App\Models\AdsReport;
use App\Enums\AdsPlatform;
use App\Http\Requests\AdsReportRequest;
use App\Services\ExcelExportService;
use App\Services\ExcelImportService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;

class AdsReportController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('show-ads-report');

        $query = AdsReport::query()->filter($request->all());

        // For Drill Down View reference
        $platformFilter = $request->filled('platform') ? AdsPlatform::tryFrom($request->platform) : null;

        // Sorting
        $sortField = $request->input('sort', 'report_date');
        $sortDirection = $request->input('direction', 'desc');

        $allowedSortFields = ['report_date', 'ads_platform_name', 'campaign_name', 'cost', 'revenue'];
        
        $query->sortable($sortField, $sortDirection, $allowedSortFields, 'report_date', 'desc');

        $totalCost = (clone $query)->sum('cost');
        $totalRevenue = (clone $query)->sum('revenue');
        $avgRoas = $totalCost > 0 ? $totalRevenue / $totalCost : 0;

        // Chart Data Extraction (Grouped by date, sorted ascending)
        $chartData = (clone $query)
            ->selectRaw('report_date, SUM(cost) as cost_sum, SUM(revenue) as revenue_sum')
            ->groupBy('report_date')
            ->orderBy('report_date', 'asc')
            ->get();

        $chartLabels = $chartData->map(fn($item) => $item->report_date->format('d M y'))->toArray();
        $chartCostData = $chartData->pluck('cost_sum')->toArray();
        $chartRevenueData = $chartData->pluck('revenue_sum')->toArray();

        $platforms = AdsPlatform::cases();
        $perPage = $request->input('per_page', 10);
        $reports = $query->paginate($perPage)->withQueryString();

        return view('ads_reports.index', compact(
            'reports',
            'totalCost',
            'totalRevenue',
            'avgRoas',
            'platforms',
            'platformFilter',
            'sortField',
            'sortDirection',
            'chartLabels',
            'chartCostData',
            'chartRevenueData'
        ));
    }

    public function create()
    {
        Gate::authorize('create-ads-report');

        return view('ads_reports.create');
    }

    public function store(AdsReportRequest $request)
    {
        Gate::authorize('create-ads-report');

        $adsReport = new AdsReport();
        $adsReport->report_date = $request->validated('date');
        $adsReport->ads_platform_name = $request->validated('ads_platform_name');
        $adsReport->campaign_name = $request->validated('campaign_name');
        $adsReport->cost = $request->validated('cost');
        $adsReport->revenue = $request->validated('revenue');
        $adsReport->save();

        return redirect()->route('ads-reports.index')->with('success', 'Data Laporan Iklan berhasil ditambahkan.');
    }

    public function edit(AdsReport $adsReport)
    {
        Gate::authorize('edit-ads-report');

        return view('ads_reports.edit', compact('adsReport'));
    }

    public function update(AdsReportRequest $request, AdsReport $adsReport)
    {
        Gate::authorize('edit-ads-report');

        $adsReport->report_date = $request->validated('date');
        $adsReport->ads_platform_name = $request->validated('ads_platform_name');
        $adsReport->campaign_name = $request->validated('campaign_name');
        $adsReport->cost = $request->validated('cost');
        $adsReport->revenue = $request->validated('revenue');
        $adsReport->save();

        return redirect()->route('ads-reports.index')->with('success', 'Data Laporan Iklan berhasil diperbarui.');
    }

    public function destroy(AdsReport $adsReport)
    {
        Gate::authorize('delete-ads-report');

        $adsReport->delete();

        return redirect()->route('ads-reports.index')->with('success', 'Data Laporan Iklan berhasil dihapus.');
    }

    public function export(Request $request)
    {
        Gate::authorize('export-ads-report');

        $reports = AdsReport::orderBy('report_date', 'desc')->get();

        return ExcelExportService::download('Export_Laporan_Iklan_' . date('Y-m-d') . '.xlsx', function ($spreadsheet, $sheet) use ($reports) {
            $sheet->setTitle('Laporan Iklan');

            $headers = ['Tanggal (YYYY-MM-DD)', 'Platform', 'Nama Campaign', 'Biaya (Cost)', 'Pendapatan (Revenue)', 'ROAS (x)'];
            $column = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($column . '1', $header);
                $column++;
            }

            ExcelExportService::styleHeader($sheet, 'A1:F1');

            $rowNum = 2;
            foreach ($reports as $report) {
                $sheet->setCellValue('A' . $rowNum, $report->report_date->format('Y-m-d'));
                $sheet->setCellValue('B' . $rowNum, $report->ads_platform_name->value);
                $sheet->setCellValue('C' . $rowNum, $report->campaign_name);
                $sheet->setCellValue('D' . $rowNum, $report->cost);
                $sheet->setCellValue('E' . $rowNum, $report->revenue);
                $sheet->setCellValueExplicit('F' . $rowNum, str_replace('x', '', $report->formatted_roas), DataType::TYPE_STRING);
                $rowNum++;
            }

            ExcelExportService::autoSizeColumns($sheet, 'A', 'F');
        });
    }

    public function template()
    {
        Gate::authorize('create-ads-report');

        return ExcelExportService::download('Template_Import_Iklan.xlsx', function ($spreadsheet, $sheet) {
            $sheet->setTitle('Template Import');

            $platforms = array_map(fn($case) => $case->value, AdsPlatform::cases());
            $headers = ['Tanggal (YYYY-MM-DD)', 'Platform (' . implode('/', $platforms) . ')', 'Nama Campaign', 'Biaya (Cost)', 'Pendapatan (Revenue)'];
            $column = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($column . '1', $header);
                $column++;
            }

            $sheet->setCellValue('A2', date('Y-m-d'));
            $sheet->setCellValue('B2', $platforms[0] ?? 'meta_ads');
            $sheet->setCellValue('C2', 'Promo Akhir Bulan');
            $sheet->setCellValue('D2', 150000);
            $sheet->setCellValue('E2', 1500000);

            $validation = $sheet->getCell('B2')->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_INFORMATION);
            $validation->setAllowBlank(false);
            $validation->setShowDropDown(true);
            $validation->setFormula1('"' . implode(',', $platforms) . '"');

            for ($i = 2; $i <= 1000; $i++) {
                $sheet->getCell('B' . $i)->setDataValidation(clone $validation);
            }

            ExcelExportService::styleHeader($sheet, 'A1:E1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'E');
        });
    }

    public function import(Request $request)
    {
        Gate::authorize('import-ads-report');

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            $platforms = array_map(fn($case) => $case->value, AdsPlatform::cases());
            $expectedHeaders = ['Tanggal (YYYY-MM-DD)', 'Platform (' . implode('/', $platforms) . ')', 'Nama Campaign', 'Biaya (Cost)', 'Pendapatan (Revenue)'];
            
            $stats = ExcelImportService::import($request->file('file'), $expectedHeaders, function ($row) use ($platforms) {
                $date = trim($row[0] ?? '');
                $platform = strtolower(trim($row[1] ?? ''));
                $campaignName = trim($row[2] ?? '');
                $cost = (float) trim($row[3] ?? 0);
                $revenue = (float) trim($row[4] ?? 0);

                if (empty($date) || empty($platform) || empty($campaignName)) {
                    return ['action' => 'skipped'];
                }

                $platformEnum = AdsPlatform::tryFrom($platform);
                if (!$platformEnum) {
                    throw new Exception("Platform '{$platform}' pada tanggal {$date} tidak valid. Platform yang diizinkan: " . implode(', ', $platforms));
                }

                $report = AdsReport::where('report_date', $date)
                    ->where('ads_platform_name', $platformEnum->value)
                    ->where('campaign_name', $campaignName)
                    ->first();

                if ($report) {
                    $report->cost = $cost;
                    $report->revenue = $revenue;
                    $report->save();
                    return ['action' => 'updated'];
                } else {
                    $newReport = new AdsReport();
                    $newReport->report_date = $date;
                    $newReport->ads_platform_name = $platformEnum->value;
                    $newReport->campaign_name = $campaignName;
                    $newReport->cost = $cost;
                    $newReport->revenue = $revenue;
                    $newReport->save();
                    return ['action' => 'imported'];
                }
            });

            return redirect()->route('ads-reports.index')
                ->with('success', "Berhasil memproses data! ({$stats['imported']} data baru ditambahkan, {$stats['updated']} data diperbarui).");
        } catch (Exception $e) {
            return redirect()->route('ads-reports.index')
                ->with('error', 'Gagal mengimpor data. Proses dibatalkan seluruhnya. Error: ' . $e->getMessage());
        }
    }
}

