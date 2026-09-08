<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\Sortable;

class FollowUpCustomer extends Model
{
    use HasFactory, HasUuids, Sortable;

    protected $fillable = [
        'customer_id',
        'follow_up_date',
        'status',
        'item_request',
        'notes',
    ];

    protected $casts = [
        'follow_up_date' => 'date',
        'status' => \App\Enums\FollowUpStatus::class,
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }
}
