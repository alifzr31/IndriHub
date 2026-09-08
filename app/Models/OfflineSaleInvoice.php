<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class OfflineSaleInvoice extends Model
{
    use HasUuids;

    protected $fillable = [
        'offline_sale_id',
        'invoice_number',
        'payment_sequence',
        'invoice_type',
        'total_amount',
        'previous_paid_amount',
        'current_paid_amount',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'invoice_type' => \App\Enums\InvoiceType::class,
        ];
    }

    protected $casts = [
        'payment_sequence' => 'integer',
        'total_amount' => 'integer',
        'previous_paid_amount' => 'integer',
        'current_paid_amount' => 'integer',
        'total_paid_so_far' => 'integer',
        'balance_due' => 'integer',
    ];

    public function getFormattedTotalAmountAttribute()
    {
        return 'Rp ' . number_format($this->total_amount, 0, ',', '.');
    }

    public function getFormattedPreviousPaidAmountAttribute()
    {
        return 'Rp ' . number_format($this->previous_paid_amount, 0, ',', '.');
    }

    public function getFormattedCurrentPaidAmountAttribute()
    {
        return 'Rp ' . number_format($this->current_paid_amount, 0, ',', '.');
    }

    public function getFormattedBalanceDueAttribute()
    {
        return 'Rp ' . number_format($this->balance_due, 0, ',', '.');
    }

    public function getBalanceDueAttribute()
    {
        if ($this->offlineSale) {
            return $this->offlineSale->grand_total - ($this->previous_paid_amount + $this->current_paid_amount);
        }
        return 0;
    }

    public function getInvoiceTypeLabelAttribute()
    {
        if ($this->invoice_type === \App\Enums\InvoiceType::DOWN_PAYMENT) {
            return 'DP / Sebagian';
        } elseif ($this->invoice_type === \App\Enums\InvoiceType::SETTLEMENT) {
            return 'Pelunasan';
        }
        return 'Lunas Langsung';
    }

    public function getTranslatedCreatedAtAttribute()
    {
        return $this->created_at->translatedFormat('d M Y, H:i');
    }

    public function offlineSale()
    {
        return $this->belongsTo(OfflineSale::class, 'offline_sale_id', 'id');
    }
}
