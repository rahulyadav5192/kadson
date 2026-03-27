<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Brands;

class Banners extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'status',
        'order_no',
        'is_button',
        'button_name',
        'button_link',
        'brand_id',
    ];

    /**
     * Get the brand associated with the banner.
     */
    public function brand()
    {
        return $this->belongsTo(Brands::class, 'brand_id');
    }
}
