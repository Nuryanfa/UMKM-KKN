<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'session_id',
        'name',
        'whatsapp',
        'address',
        'notes',
        'subtotal',
        'status',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    public function getSubtotalFormatted()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }
}
