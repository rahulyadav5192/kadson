<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductItems extends Model
{
    protected $fillable = [
        'product_id',
        'product_code',
        'name',
        'image',
        'description',
        'specification',
        'quantity',
        'order_no',
        'status',
        'price',
        'category_id',
        'sub_category_id',
        'brand_id',
        'heights',
        'base_material'
    ];

    protected $casts = [
        'heights' => 'array',
    ];

    public function subCategory()
    {
        return $this->belongsTo(SubCategories::class, 'sub_category_id');
    }
}
