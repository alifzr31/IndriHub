<?php

namespace App\Http\Controllers;

use App\Models\SocialMediaReport;
use App\Enums\SocialMediaPlatform;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use App\Services\ExcelImportService;
use App\Services\ExcelExportService;
use Exception;

class SocialMediaReportController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('show-social-media-report');

        $query = SocialMediaReport::query()->filter($request->all());

        // For Drill Down View reference
        $platformFilter = $request->filled('platform') ? SocialMediaPlatform::tryFrom($request->platform) : null;

        // Sorting
        $sortField = $request->input('sort', 'report_date');
        $sortDirection = $request->input('direction', 'desc');

        $allowedSortFields = ['report_date', 'social_media_platform_name', 'source', 'audiences', 'visitors', 'uploads', 'likes', 'impressions', 'click_bio'];

        $query->sortable($sortField, $sortDirection, $allowedSortFields, 'report_date', 'desc');

        $totalAudiences = 0;
        $totalNewFollowers = 0;
        $totalUnfollowers = 0;

        $platformsInQuery = (clone $query)->select('social_media_platform_name')->distinct()->pluck('social_media_platform_name');

        foreach ($platformsInQuery as $platform) {
            $latestInPeriod = (clone $query)->where('social_media_platform_name', $platform)
                ->orderBy('report_date', 'desc')
                ->first();
            $latestAudience = $latestInPeriod ? $latestInPeriod->audiences : 0;
            $totalAudiences += $latestAudience;
        }

        $allReportsInPeriod = (clone $query)->get();
        foreach ($allReportsInPeriod as $report) {
            $totalNewFollowers += $report->new_followers ?? 0;
            $totalUnfollowers += $report->unfollowers ?? 0;
        }

        $totalVisitors    = (clone $query)->sum('visitors');
        $totalUploads     = (clone $query)->sum('uploads');
        $totalLikes       = (clone $query)->sum('likes');
        $totalImpressions = (clone $query)->sum('impressions');
        $totalClickBio    = (clone $query)->sum('click_bio');
        $avgCtr = $totalImpressions > 0 ? ($totalClickBio / $totalImpressions) * 100 : 0;

        // Hitung KPI Target (filter per platform jika dipilih)
        $targetQuery = \App\Models\SocialMediaTarget::query();
        if ($platformFilter) {
            $targetQuery->where('social_media_platform_name', $platformFilter->value);
        }
        $targetAudiences = $targetQuery->sum('target_audiences');
        $targetVisitors  = (clone $targetQuery)->sum('target_visitors');
        $targetUploads   = (clone $targetQuery)->sum('target_uploads');
        $targetLikes     = (clone $targetQuery)->sum('target_likes');

        // Chart Data Extraction (Grouped by date, sorted ascending)
        $chartData = (clone $query)
            ->selectRaw('report_date, SUM(audiences) as audiences_sum, SUM(visitors) as visitors_sum, SUM(uploads) as uploads_sum, SUM(likes) as likes_sum, SUM(click_bio) as click_bio_sum, SUM(impressions) as impressions_sum')
            ->groupBy('report_date')
            ->orderBy('report_date', 'asc')
            ->get();

        $chartLabels = $chartData->map(fn($item) => \Carbon\Carbon::parse($item->report_date)->format('d M y'))->toArray();
        $chartAudiencesData = $chartData->pluck('audiences_sum')->toArray();
        $chartVisitorsData = $chartData->pluck('visitors_sum')->toArray();
        $chartUploadsData = $chartData->pluck('uploads_sum')->toArray();
        $chartLikesData = $chartData->pluck('likes_sum')->toArray();
        $chartClickBioData = $chartData->pluck('click_bio_sum')->toArray();
        $chartImpressionsData = $chartData->pluck('impressions_sum')->toArray();

        $platforms = SocialMediaPlatform::cases();

        $perPage = $request->input('per_page', 10);
        $reports = $query->paginate($perPage)->withQueryString();

        return view('social_media_reports.index', compact(
            'reports',
            'platforms',
            'platformFilter',
            'totalAudiences',
            'totalNewFollowers',
            'totalUnfollowers',
            'totalVisitors',
            'totalUploads',
            'totalLikes',
            'totalImpressions',
            'totalClickBio',
            'avgCtr',
            'targetAudiences',
            'targetVisitors',
            'targetUploads',
            'targetLikes',
            'sortField',
            'sortDirection',
            'chartLabels',
            'chartAudiencesData',
            'chartVisitorsData',
            'chartUploadsData',
            'chartLikesData',
            'chartClickBioData',
            'chartImpressionsData'
        ));
    }

    public function create()
    {
        Gate::authorize('create-social-media-report');

        return view('social_media_reports.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('create-social-media-report');

        $validated = $request->validate([
            'report_date' => 'required|date',
            'social_media_platform_name' => 'required|string',
            'source' => 'nullable|string|max:255',
            'audiences' => 'required|integer|min:0',
            'visitors' => 'required|integer|min:0',
            'uploads' => 'required|integer|min:0',
            'likes' => 'required|integer|min:0',
            'click_bio' => 'required|integer|min:0',
            'impressions' => 'required|integer|min:0',
        ]);

        // Cek apakah data dengan kombinasi tanggal + platform yang sama sudah ada
        $exists = SocialMediaReport::where('report_date', $validated['report_date'])
            ->where('social_media_platform_name', $validated['social_media_platform_name'])
            ->exists();

        if ($exists) {
            $platformEnum = \App\Enums\SocialMediaPlatform::tryFrom($validated['social_media_platform_name']);
            $platformLabel = $platformEnum ? $platformEnum->label() : $validated['social_media_platform_name'];
            return back()->withInput()->with('error', "Data laporan {$platformLabel} untuk tanggal {$validated['report_date']} sudah ada. Gunakan fitur Edit untuk mengubah data tersebut.");
        }

        SocialMediaReport::create($validated);

        return redirect()->route('social-media-reports.index')->with('success', 'Data Laporan Sosmed berhasil ditambahkan.');
    }

    public function edit(SocialMediaReport $socialMediaReport)
    {
        Gate::authorize('edit-social-media-report');

        return view('social_media_reports.edit', compact('socialMediaReport'));
    }

    public function update(Request $request, SocialMediaReport $socialMediaReport)
    {
        Gate::authorize('edit-social-media-report');

        $validated = $request->validate([
            'report_date' => 'required|date',
            'social_media_platform_name' => 'required|string',
            'source' => 'nullable|string|max:255',
            'audiences' => 'required|integer|min:0',
            'visitors' => 'required|integer|min:0',
            'uploads' => 'required|integer|min:0',
            'likes' => 'required|integer|min:0',
            'click_bio' => 'required|integer|min:0',
            'impressions' => 'required|integer|min:0',
        ]);

        $socialMediaReport->update($validated);

        return redirect()->route('social-media-reports.index')->with('success', 'Data Laporan Sosmed berhasil diperbarui.');
    }

    public function destroy(SocialMediaReport $socialMediaReport)
    {
        Gate::authorize('delete-social-media-report');

        $socialMediaReport->delete();

        return redirect()->route('social-media-reports.index')->with('success', 'Data Laporan Sosmed berhasil dihapus.');
    }

    public function export(Request $request)
    {
        Gate::authorize('export-social-media-report');

        $reports = SocialMediaReport::orderBy('report_date', 'desc')->get();

        return ExcelExportService::download('Export_Laporan_Sosmed_' . date('Y-m-d') . '.xlsx', function ($spreadsheet, $sheet) use ($reports) {
            $sheet->setTitle('Laporan Sosmed');

            $headers = ['Tanggal (YYYY-MM-DD)', 'Platform', 'Sumber (Opsional)', 'Followers', 'Visitors', 'Uploads', 'Likes', 'Click Bio', 'Impressions', 'CTR (%)'];
            $column = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($column . '1', $header);
                $column++;
            }

            ExcelExportService::styleHeader($sheet, 'A1:J1');

            $rowNum = 2;
            foreach ($reports as $report) {
                $sheet->setCellValue('A' . $rowNum, $report->report_date->format('Y-m-d'));
                $sheet->setCellValue('B' . $rowNum, $report->social_media_platform_name->value);
                $sheet->setCellValue('C' . $rowNum, $report->source);
                $sheet->setCellValue('D' . $rowNum, $report->audiences);
                $sheet->setCellValue('E' . $rowNum, $report->visitors);
                $sheet->setCellValue('F' . $rowNum, $report->uploads);
                $sheet->setCellValue('G' . $rowNum, $report->likes);
                $sheet->setCellValue('H' . $rowNum, $report->click_bio);
                $sheet->setCellValue('I' . $rowNum, $report->impressions);
                $sheet->setCellValueExplicit('J' . $rowNum, str_replace('%', '', $report->ctr), DataType::TYPE_STRING);
                $rowNum++;
            }

            ExcelExportService::autoSizeColumns($sheet, 'A', 'J');
        });
    }

    public function template()
    {
        Gate::authorize('create-social-media-report');

        return ExcelExportService::download('Template_Import_Sosmed.xlsx', function ($spreadsheet, $sheet) {
            $sheet->setTitle('Template Import');

            $platforms = array_map(fn($case) => $case->value, SocialMediaPlatform::cases());
            $headers = ['Tanggal (YYYY-MM-DD)', 'Platform (' . implode('/', $platforms) . ')', 'Sumber (Opsional)', 'Followers', 'Visitors', 'Uploads', 'Likes', 'Click Bio', 'Impressions'];
            $column = 'A';
            foreach ($headers as $header) {
                $sheet->setCellValue($column . '1', $header);
                $column++;
            }

            $sheet->setCellValue('A2', date('Y-m-d'));
            $sheet->setCellValue('B2', $platforms[0] ?? 'instagram');
            $sheet->setCellValue('C2', 'FYP');
            $sheet->setCellValue('D2', 1500);
            $sheet->setCellValue('E2', 300);
            $sheet->setCellValue('F2', 2);
            $sheet->setCellValue('G2', 150);
            $sheet->setCellValue('H2', 20);
            $sheet->setCellValue('I2', 5000);

            $validation = $sheet->getCell('B2')->getDataValidation();
            $validation->setType(DataValidation::TYPE_LIST);
            $validation->setErrorStyle(DataValidation::STYLE_INFORMATION);
            $validation->setAllowBlank(false);
            $validation->setShowDropDown(true);
            $validation->setFormula1('"' . implode(',', $platforms) . '"');

            for ($i = 2; $i <= 1000; $i++) {
                $sheet->getCell('B' . $i)->setDataValidation(clone $validation);
            }

            ExcelExportService::styleHeader($sheet, 'A1:I1');
            ExcelExportService::autoSizeColumns($sheet, 'A', 'I');
        });
    }

    public function import(Request $request)
    {
        Gate::authorize('import-social-media-report');

        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            $platforms = array_map(fn($case) => $case->value, SocialMediaPlatform::cases());
            $expectedHeaders = ['Tanggal (YYYY-MM-DD)', 'Platform (' . implode('/', $platforms) . ')', 'Sumber (Opsional)', 'Followers', 'Visitors', 'Uploads', 'Likes', 'Click Bio', 'Impressions'];

            $stats = ExcelImportService::import($request->file('file'), $expectedHeaders, function ($row) use ($platforms) {
                $date = trim($row[0] ?? '');
                $platform = strtolower(trim($row[1] ?? ''));
                $source = trim($row[2] ?? '');
                $source = $source === '' ? null : $source;
                $audiences = (int) trim($row[3] ?? 0);
                $visitors = (int) trim($row[4] ?? 0);
                $uploads = (int) trim($row[5] ?? 0);
                $likes = (int) trim($row[6] ?? 0);
                $clickBio = (int) trim($row[7] ?? 0);
                $impressions = (int) trim($row[8] ?? 0);

                if (empty($date) || empty($platform)) {
                    return ['action' => 'skipped'];
                }

                $platformEnum = SocialMediaPlatform::tryFrom($platform);
                if (!$platformEnum) {
                    throw new Exception("Platform '{$platform}' pada tanggal {$date} tidak valid. Platform yang diizinkan: " . implode(', ', $platforms));
                }

                $report = SocialMediaReport::where('report_date', $date)
                    ->where('social_media_platform_name', $platformEnum->value)
                    ->where('source', $source)
                    ->first();

                if ($report) {
                    $report->audiences = $audiences;
                    $report->visitors = $visitors;
                    $report->uploads = $uploads;
                    $report->likes = $likes;
                    $report->click_bio = $clickBio;
                    $report->impressions = $impressions;
                    $report->save();
                    return ['action' => 'updated'];
                } else {
                    $newReport = new SocialMediaReport();
                    $newReport->report_date = $date;
                    $newReport->social_media_platform_name = $platformEnum->value;
                    $newReport->source = $source;
                    $newReport->audiences = $audiences;
                    $newReport->visitors = $visitors;
                    $newReport->uploads = $uploads;
                    $newReport->likes = $likes;
                    $newReport->click_bio = $clickBio;
                    $newReport->impressions = $impressions;
                    $newReport->save();
                    return ['action' => 'imported'];
                }
            });

            return redirect()->route('social-media-reports.index')
                ->with('success', "Berhasil memproses data! ({$stats['imported']} data baru ditambahkan, {$stats['updated']} data diperbarui).");
        } catch (Exception $e) {
            return redirect()->route('social-media-reports.index')
                ->with('error', 'Gagal mengimpor data. Proses dibatalkan seluruhnya. Error: ' . $e->getMessage());
        }
    }
}
