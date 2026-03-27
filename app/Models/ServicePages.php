<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServicePages extends Model
{
    use HasFactory;

    protected $table = 'service_pages';

    protected $fillable = [
        'short_title',
        'main_title',
        'image',
        'description',
        'order_no',
        'status',
    ];
}

