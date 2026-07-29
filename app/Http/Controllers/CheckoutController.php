<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = $this->getCart($request);

        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('products.index')->with('error', 'Keranjang belanja Anda kosong.');
        }

        return view('public.checkout.index', compact('cart'));
    }

    private function getCart(Request $request)
    {
        if (\Illuminate\Support\Facades\Auth::check()) {
            return Cart::with('items.product')->where('user_id', \Illuminate\Support\Facades\Auth::id())->first();
        }
        $sessionId = $request->session()->getId();
        return Cart::with('items.product')->where('session_id', $sessionId)->first();
    }

    public function process(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'whatsapp' => 'required|string',
            'address' => 'required|string',
        ]);

        $cart = $this->getCart($request);

        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('products.index')->with('error', 'Keranjang belanja Anda kosong.');
        }
        
        $subtotal = $cart->getSubtotal();

        // Create Order
        $order = Order::create([
            'session_id' => $request->session()->getId(),
            'name' => $request->name,
            'whatsapp' => $request->whatsapp,
            'address' => $request->address,
            'notes' => $request->notes, // Assuming notes field exists in form, if not it will be null
            'subtotal' => $subtotal,
            'status' => 'pending',
        ]);

        // Create Order Items
        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->nama_produk,
                'price' => $item->product->harga,
                'quantity' => $item->quantity,
                'subtotal' => $item->getSubtotal(),
            ]);
        }

        // WhatsApp Admin Number (Usually configured in settings)
        $adminWa = setting('kontak_telepon', env('ADMIN_WHATSAPP', '6281234567890'));
        // Clean up WA number (remove spaces, leading zero to 62, etc)
        $adminWa = preg_replace('/[^0-9]/', '', $adminWa);
        if (substr($adminWa, 0, 1) === '0') {
            $adminWa = '62' . substr($adminWa, 1);
        }
        
        $message = "Halo Admin Desa Mandiri, saya ingin memesan:\n\n";
        
        foreach ($cart->items as $item) {
            $message .= "- {$item->product->nama_produk} (x{$item->quantity}) : Rp " . number_format($item->getSubtotal(), 0, ',', '.') . "\n";
        }
        
        $message .= "\nTotal: Rp " . number_format($subtotal, 0, ',', '.') . "\n";
        
        $message .= "\nInformasi Pemesan:\n";
        $message .= "Nama: {$request->name}\n";
        $message .= "No WA: {$request->whatsapp}\n";
        $message .= "Alamat:\n{$request->address}\n\n";
        $message .= "Order ID: #ORD-".str_pad($order->id, 4, '0', STR_PAD_LEFT)."\n";
        $message .= "Mohon informasi ketersediaan dan ongkos kirim. Terima kasih.";

        // Clear cart after checkout
        $cart->items()->delete();
        $cart->delete();
        
        $waUrl = "https://wa.me/{$adminWa}?text=" . urlencode($message);

        return redirect()->away($waUrl);
    }
}
