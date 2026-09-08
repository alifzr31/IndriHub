<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class OnlineSaleItem extends Model
{
    use HasUuids;

    protected $fillable = [
        'online_sale_id',
        'mp_product_name',
        'mp_variation_name',
        'sku_ref',
        'qty',
        'cancelled_qty',
        'returned_qty',
        'cancel_reason',
        'return_reason',
        'price',
        'subtotal'
    ];

    protected $casts = [
        'qty' => 'integer',
        'price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function onlineSale()
    {
        return $this->belongsTo(OnlineSale::class);
    }

}
