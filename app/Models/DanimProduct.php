<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DanimProduct extends Model
{
    use HasFactory;

    protected $table = 'danim_products';

    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'category',
        'subcategory',
        'brand',
        'size',
        'color',
        'material',
        'style',
        'fit',
        'occasion',
        'season',
        'price',
        'discount',
        'stock',
        'is_active',
        'created_at',
        'updated_at',
    ];
}

