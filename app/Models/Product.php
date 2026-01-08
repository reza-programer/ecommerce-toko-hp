<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'price',
        'discount_percent',
        'stock',
        'description',
        'image_path',
    ];

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }
}
