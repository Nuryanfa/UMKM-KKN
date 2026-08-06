<?php

namespace App\Services\Order;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;

class OrderService
{
    /**
     * Create a new order with its items.
     * 
     * @param array $buyerData
     * @param array $cartItems
     * @param float $subtotal
     * @param string $sessionId
     * @return Order
     */
    public function createOrder(array $buyerData, array $cartItems, float $subtotal, string $sessionId): Order
    {
        // Generate unique order code (e.g. ORD-20250101-XXXX)
        $orderCode = 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(4));

        $order = Order::create([
            'order_code' => $orderCode,
            'session_id' => $sessionId,
            'name' => $buyerData['nama_pembeli'],
            'whatsapp' => $buyerData['telepon'],
            'address' => $buyerData['alamat'],
            'notes' => $buyerData['catatan'] ?? null,
            'subtotal' => $subtotal,
            'status' => 'draft',
        ]);

        foreach ($cartItems as $item) {
            $itemTotal = $item['price'] * $item['quantity'];
            
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $itemTotal,
            ]);
        }

        return $order;
    }
}
