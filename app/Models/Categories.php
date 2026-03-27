<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'image', 'status','show_category','show_in_menu','order_no','banner_image','brand_id'
    ];

    public function subCategories()
    {
        return $this->hasMany(SubCategories::class, 'category_id');
    }
}
