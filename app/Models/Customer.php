<?php

namespace App\Models;

use App\Helpers\CryptoHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Sortable;

class Customer extends Model
{
    use HasFactory, HasUuids, Sortable;

    protected $fillable = [
        'name',
        'phone_number',
        'phone_number_hash',
        'address',
        'address_hash',
        'description',
    ];

    public function getPhoneNumberAttribute($value)
    {
        if ($value === null) return null;

        try {
            return CryptoHelper::data_decrypt($value);
        } catch (\Throwable $th) {
            //throw $th;
            return $value;
        }
    }

    public function getPhoneNumberMaskedAttribute()
    {
        $phoneNumber = $this->phone_number;

        if (!$phoneNumber) return null;

        return substr($phoneNumber, 0, 5) . str_repeat('*', 5) . substr($phoneNumber, -2);
    }

    public function setPhoneNumberAttribute($value)
    {
        if ($value === null) {
            $this->attributes['phone_number'] = null;
            $this->attributes['phone_number_hash'] = null;
            return;
        }

        $value = preg_replace('/\D+/', '', $value);

        if (str_starts_with($value, '0')) {
            $value = '62' . substr($value, 1);
        }

        $this->attributes['phone_number'] = CryptoHelper::data_encrypt($value);
        $this->attributes['phone_number_hash'] = CryptoHelper::data_hash($value);
    }

    public function getAddressAttribute($value)
    {
        if ($value === null) return null;

        try {
            return CryptoHelper::data_decrypt($value);
        } catch (\Throwable $th) {
            //throw $th;
            return $value;
        }
    }

    public function setAddressAttribute($value)
    {
        if ($value === null) {
            $this->attributes['address'] = null;
            $this->attributes['address_hash'] = null;
            return;
        }

        $this->attributes['address'] = CryptoHelper::data_encrypt($value);
        $this->attributes['address_hash'] = CryptoHelper::data_hash($value);
    }

    public function followUpCustomer()
    {
        return $this->hasMany(FollowUpCustomer::class, 'customer_id', 'id');
    }
}
