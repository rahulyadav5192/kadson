<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;
    protected $fillable = [
        'category_id', 'blog_name', 'blog_date', 'blog_image', 'short_description', 'order_no', 'status'
    ];
}
