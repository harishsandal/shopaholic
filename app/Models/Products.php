<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'sku',
        'status',
        'price',
        'discount_price',
        'minimum_quantity',
        'category_id',
        'slug',
        'description',
        'image'
    ];
}
