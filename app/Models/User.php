<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Helpers\CryptoHelper;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Traits\Sortable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasUuids, HasRoles, HasFactory, Notifiable, Sortable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'phone_number',
        'phone_number_hash',
        'address',
        'address_hash',
        'username',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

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

    public function todos()
    {
        return $this->hasMany(Todo::class);
    }
}
