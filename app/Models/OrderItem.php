<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'price',
        'quantity',
        'subtotal',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
    
    public function getPriceFormatted()
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }
    
    public function getSubtotalFormatted()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }
}
