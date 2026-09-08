<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExcelExportService
{
    /**
     * Handle the creation and download of an Excel file using StreamedResponse.
     *
     * @param string $fileName
     * @param callable $callback Receives ($spreadsheet, $sheet) to populate the file.
     * @return StreamedResponse
     */
    public static function download(string $fileName, callable $callback): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Call the callback to populate data, headers, and specific styling
        $callback($spreadsheet, $sheet);

        $writer = new Xlsx($spreadsheet);

        $response = new StreamedResponse(function () use ($writer) {
            $writer->save('php://output');
        });

        $response->headers->set('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . urlencode($fileName) . '"');
        $response->headers->set('Cache-Control', 'max-age=0');

        return $response;
    }

    /**
     * Apply standard gray, bold styling to a header range.
     *
     * @param \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet
     * @param string $range e.g. 'A1:M1'
     */
    public static function styleHeader($sheet, string $range)
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => ['bold' => true],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FFEEEEEE'],
            ],
        ]);
    }

    /**
     * Auto-size columns within a given range.
     *
     * @param \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet
     * @param string $startCol e.g. 'A'
     * @param string $endCol e.g. 'M'
     */
    public static function autoSizeColumns($sheet, string $startCol, string $endCol)
    {
        foreach (range($startCol, $endCol) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }
}
