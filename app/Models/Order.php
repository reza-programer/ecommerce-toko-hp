<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'recipient_name',
        'recipient_phone',
        'recipient_address',
        'recipient_city',
        'recipient_postal_code',
        'recipient_notes',
        'quantity',
        'total_price',
        'shipping_cost',
        'grand_total',
        'shipping_service',
        'shipping_etd',
        'tracking_number',
        'status',
        'payment_status',
        'payment_method',
        'midtrans_order_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function review()
    {
        return $this->hasOne(ProductReview::class);
    }
}
