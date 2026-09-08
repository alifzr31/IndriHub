<?php

namespace App\Traits;

trait ParsesNumericValues
{
    /**
     * Parse numeric values supporting both Indonesian and US formats
     * Example: 14.500,50 (ID) or 14,500.50 (US)
     *
     * @param mixed $value
     * @return float
     */
    protected function parseNumericValue($value): float
    {
        if (is_int($value)) {
            return (float) $value;
        }

        if (is_float($value)) {
            // Excel (US locale) sering mengubah input "111.644" menjadi float 111.644
            // Dalam konteks IDR, jika persis ada 3 angka desimal, itu hampir pasti pemisah ribuan.
            $strVal = (string) $value;
            $parts = explode('.', $strVal);
            if (count($parts) === 2 && strlen($parts[1]) === 3) {
                return (float) str_replace('.', '', $strVal);
            }
            return $value;
        }

        $value = trim((string) $value);
        if (empty($value)) return 0.0;

        // Hanya sisakan angka, titik, koma, dan minus
        $value = preg_replace('/[^0-9\.,\-]/', '', $value);

        $lastDotPos = strrpos($value, '.');
        $lastCommaPos = strrpos($value, ',');

        if ($lastCommaPos !== false && $lastDotPos !== false) {
            if ($lastCommaPos > $lastDotPos) {
                // 1.000.000,50 (Format Indonesia)
                $value = str_replace('.', '', $value);
                $value = str_replace(',', '.', $value);
            } else {
                // 1,000,000.50 (Format US)
                $value = str_replace(',', '', $value);
            }
        } elseif ($lastCommaPos !== false) {
            $parts = explode(',', $value);
            if (count($parts) === 2) {
                if (strlen($parts[1]) === 3) {
                    // Kemungkinan besar ribuan US: 1,000 -> 1000
                    $value = str_replace(',', '', $value);
                } else {
                    // Desimal IDR: 1000,50 atau 14896,7622 -> 1000.50 / 14896.7622
                    $value = str_replace(',', '.', $value);
                }
            } else {
                // 1,000,000 -> 1000000
                $value = str_replace(',', '', $value);
            }
        } elseif ($lastDotPos !== false) {
            $parts = explode('.', $value);
            if (count($parts) === 2) {
                if (strlen($parts[1]) === 3) {
                    // Kemungkinan besar ribuan IDR: 1.000 -> 1000
                    $value = str_replace('.', '', $value);
                } else {
                    // Desimal US: 1000.50 atau 14896.7622 -> biarkan titiknya
                }
            } else {
                // 1.000.000 -> 1000000
                $value = str_replace('.', '', $value);
            }
        }

        return (float) $value;
    }
}
