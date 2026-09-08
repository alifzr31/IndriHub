<?php

namespace App\Services;

use Exception;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\IReadFilter;

class ExcelImportService
{
    /**
     * Handle the Excel import process generically using Chunk Reading for lower memory usage.
     *
     * @param UploadedFile $file The uploaded Excel file.
     * @param array $expectedHeaders The expected headers in the first row.
     * @param callable $rowProcessor The callback to process each row. Receives ($row) and must return true if processed, false if skipped.
     * @param int $chunkSize How many rows to process per chunk.
     * @return array Returns an array with 'imported' and 'updated' counts
     * @throws Exception
     */
    public static function import(UploadedFile $file, array $expectedHeaders, callable $rowProcessor, int $chunkSize = 500): array
    {
        $filePath = $file->getPathname();

        // Setup Reader
        $reader = IOFactory::createReaderForFile($filePath);
        $reader->setReadDataOnly(true);

        // Get total rows to determine chunks
        $worksheetInfo = $reader->listWorksheetInfo($filePath);
        $totalRows = $worksheetInfo[0]['totalRows'];

        if ($totalRows < 2) {
            throw new Exception("File yang diunggah kosong atau tidak memiliki data.");
        }

        // Define our ChunkReadFilter anonymously
        $chunkFilter = new class implements IReadFilter {
            private int $startRow = 0;
            private int $endRow = 0;

            public function setRows(int $startRow, int $chunkSize): void
            {
                $this->startRow = $startRow;
                $this->endRow = $startRow + $chunkSize;
            }

            public function readCell($columnAddress, $row, $worksheetName = ''): bool
            {
                // Always read row 1 (Header), and rows in the current chunk
                if ($row == 1 || ($row >= $this->startRow && $row < $this->endRow)) {
                    return true;
                }
                return false;
            }
        };

        $reader->setReadFilter($chunkFilter);

        // --- Validate Header ---
        // We only read row 1 to 2 just to get the header securely
        $chunkFilter->setRows(1, 1);
        $spreadsheet = $reader->load($filePath);
        $actualHeaders = $spreadsheet->getActiveSheet()->toArray()[0] ?? [];
        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        foreach ($expectedHeaders as $index => $expected) {
            if (!isset($actualHeaders[$index]) || trim($actualHeaders[$index]) !== $expected) {
                throw new Exception("Format file tidak sesuai dengan template. Harap unduh dan gunakan template yang telah disediakan.");
            }
        }

        $stats = ['imported' => 0, 'updated' => 0];

        // --- Process Data in Chunks ---
        DB::beginTransaction();
        try {
            for ($startRow = 2; $startRow <= $totalRows; $startRow += $chunkSize) {
                // Tell the filter which rows we want
                $chunkFilter->setRows($startRow, $chunkSize);

                // Load only the chunk
                $spreadsheet = $reader->load($filePath);
                $sheetData = $spreadsheet->getActiveSheet()->toArray();

                foreach ($sheetData as $rowIndex => $row) {
                    // PhpSpreadsheet returns the header row again because we forced the filter to always read row 1
                    if ($rowIndex === 0) continue;

                    // Skip completely empty rows
                    if (empty(array_filter($row))) continue;

                    // rowProcessor should return ['action' => 'imported'|'updated'|'skipped']
                    $result = $rowProcessor($row);
                    if (isset($result['action'])) {
                        if ($result['action'] === 'imported') $stats['imported']++;
                        if ($result['action'] === 'updated') $stats['updated']++;
                    }
                }

                // Free up memory manually before the next loop
                $spreadsheet->disconnectWorksheets();
                unset($spreadsheet);
            }
            DB::commit();
            return $stats;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
