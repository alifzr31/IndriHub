<?php

namespace App\Models;

use App\Helpers\CryptoHelper;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Traits\Sortable;

class OfflineSale extends Model
{
    use HasFactory, HasUuids, Sortable;

    protected $fillable = [
        'id',
        'customer_id',
        'customer_name',
        'customer_phone_number',
        'customer_phone_number_hash',
        'customer_address',
        'customer_address_hash',
        'transaction_date',
        'notes',
        'grand_total',
        'payment_status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payment_status' => \App\Enums\PaymentStatus::class,
        ];
    }

    protected $casts = [
        'transaction_date' => 'datetime',
        'grand_total' => 'integer',
    ];

    public function getCustomerPhoneNumberAttribute($value)
    {
        if ($value === null) return null;

        try {
            return CryptoHelper::data_decrypt($value);
        } catch (\Throwable $th) {
            //throw $th;
            return $value;
        }
    }

    public function getCustomerPhoneNumberMaskedAttribute()
    {
        $phoneNumber = $this->phone_number;

        if (!$phoneNumber) return null;

        return substr($phoneNumber, 0, 5) . str_repeat('*', 5) . substr($phoneNumber, -2);
    }

    public function setCustomerPhoneNumberAttribute($value)
    {
        if ($value === null) {
            $this->attributes['customer_phone_number'] = null;
            $this->attributes['customer_phone_number_hash'] = null;
            return;
        }

        $value = preg_replace('/\D+/', '', $value);

        if (str_starts_with($value, '0')) {
            $value = '62' . substr($value, 1);
        }

        $this->attributes['customer_phone_number'] = CryptoHelper::data_encrypt($value);
        $this->attributes['customer_phone_number_hash'] = CryptoHelper::data_hash($value);
    }

    public function getCustomerAddressAttribute($value)
    {
        if ($value === null) return null;

        try {
            return CryptoHelper::data_decrypt($value);
        } catch (\Throwable $th) {
            //throw $th;
            return $value;
        }
    }

    public function setCustomerAddressAttribute($value)
    {
        if ($value === null) {
            $this->attributes['customer_address'] = null;
            $this->attributes['customer_address_hash'] = null;
            return;
        }

        $this->attributes['customer_address'] = CryptoHelper::data_encrypt($value);
        $this->attributes['customer_address_hash'] = CryptoHelper::data_hash($value);
    }

    public function getFormattedTransactionDateAttribute()
    {
        return $this->transaction_date->format('Y-m-d H:i:s');
    }

    public function getTranslatedTransactionDateAttribute()
    {
        return $this->transaction_date->translatedFormat('d M Y, H:i');
    }

    public function getFormattedTransactionDateShortAttribute()
    {
        return $this->transaction_date->format('d/m/Y H:i');
    }

    public function getFormattedGrandTotalAttribute()
    {
        return 'Rp ' . number_format($this->grand_total, 0, ',', '.');
    }

    public function getTotalPaidSoFarAttribute()
    {
        return $this->offlineSaleInvoices->sum('current_paid_amount');
    }

    public function getBalanceDueAttribute()
    {
        return $this->grand_total - $this->total_paid_so_far;
    }

    public function getFormattedBalanceDueAttribute()
    {
        return 'Rp ' . number_format($this->balance_due, 0, ',', '.');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function offlineSaleItems()
    {
        return $this->hasMany(OfflineSaleItem::class, 'offline_sale_id', 'id');
    }

    public function offlineSaleInvoices()
    {
        return $this->hasMany(OfflineSaleInvoice::class, 'offline_sale_id', 'id');
    }
}
