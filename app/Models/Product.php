<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'category',
        'price',
        'quantity',
        'tax_percent',
        'discount_percent',
    ];

    public function saleItems(): HasMany
    {
        return $this->hasMany(SalesItem::class);
    }
}
