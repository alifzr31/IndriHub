<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use App\Traits\Sortable;

class ProductCategory extends Model
{
    use HasFactory, HasUuids, Sortable;

    protected $fillable = [
        'code',
        'name',
        'description',
    ];

    public function product()
    {
        return $this->hasMany(Product::class, 'category_id', 'id');
    }
}
