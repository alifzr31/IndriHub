<?php

namespace App\Services;

use App\Models\OfflineSaleInvoice;

class InvoiceService
{
    /**
     * Generate a sequential invoice number for Offline Sales.
     * Format: INV-YYMMDD-XXXX
     *
     * @return string
     */
    public static function generateOfflineSaleInvoiceNumber(): string
    {
        $today = date('ymd');
        
        $lastInvoice = OfflineSaleInvoice::where('invoice_number', 'like', "INV-{$today}-%")
            ->orderBy('invoice_number', 'desc')
            ->first();

        $sequence = 1;
        
        if ($lastInvoice) {
            $parts = explode('-', $lastInvoice->invoice_number);
            $lastSequence = (int) end($parts);
            $sequence = $lastSequence + 1;
        }

        return "INV-{$today}-" . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
