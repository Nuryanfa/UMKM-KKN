<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    /**
     * Display the cart contents.
     */
    public function index()
    {
        $cart = Session::get('cart', []);
        
        // Calculate subtotal
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        return view('public.cart.index', compact('cart', 'subtotal'));
    }

    /**
     * Add a product to the cart.
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::with('umkm')->findOrFail($request->product_id);
        $cart = Session::get('cart', []);
        
        $cartKey = 'product_' . $product->id;
        
        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $request->quantity;
        } else {
            $cart[$cartKey] = [
                'id' => $product->id,
                'name' => $product->nama_produk,
                'price' => $product->harga,
                'quantity' => $request->quantity,
                'image' => $product->foto_produk,
                'umkm_name' => $product->umkm ? $product->umkm->nama_umkm : '-',
                'slug' => $product->slug
            ];
        }
        
        Session::put('cart', $cart);
        
        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = Session::get('cart', []);
        $cartKey = 'product_' . $request->product_id;

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] = $request->quantity;
            Session::put('cart', $cart);
            return response()->json(['success' => true, 'message' => 'Keranjang diperbarui']);
        }
        
        return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan di keranjang'], 404);
    }

    /**
     * Remove an item from the cart.
     */
    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required'
        ]);

        $cart = Session::get('cart', []);
        $cartKey = 'product_' . $request->product_id;

        if (isset($cart[$cartKey])) {
            unset($cart[$cartKey]);
            Session::put('cart', $cart);
            return redirect()->back()->with('success', 'Produk dihapus dari keranjang.');
        }

        return redirect()->back()->with('error', 'Produk tidak ditemukan.');
    }
    
    /**
     * Show checkout form
     */
    public function checkout()
    {
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }
        
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        return view('public.cart.checkout', compact('cart', 'subtotal'));
    }

    /**
     * Process Checkout
     */
    public function processCheckout(Request $request)
    {
        $request->validate([
            'namaLengkap' => 'required|string|max:255',
            'noWhatsapp' => 'required|string|max:20',
            'alamatLengkap' => 'required|string',
            'catatanTambahan' => 'nullable|string',
        ]);

        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // 1. Create Order
        $order = \App\Models\Order::create([
            'session_id' => $request->session()->getId(),
            'name' => $request->namaLengkap,
            'whatsapp' => $request->noWhatsapp,
            'address' => $request->alamatLengkap,
            'notes' => $request->catatanTambahan,
            'subtotal' => $subtotal,
            'status' => 'Baru',
        ]);

        // 2. Create Order Items and build WA message
        $message = "Halo, saya ingin memesan produk dari Desa Mandiri.\n\n";
        $message .= "*Data Pembeli*\n";
        $message .= "Nama: {$order->name}\n";
        $message .= "No. WA: {$order->whatsapp}\n";
        $message .= "Alamat: {$order->address}\n";
        if ($order->notes) {
            $message .= "Catatan: {$order->notes}\n";
        }
        $message .= "\n*Rincian Pesanan:*\n";

        $i = 1;
        foreach ($cart as $item) {
            $itemTotal = $item['price'] * $item['quantity'];
            
            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'product_name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $itemTotal,
            ]);
            
            $message .= "{$i}. {$item['name']}\n";
            $message .= "   Jumlah: {$item['quantity']}\n";
            $message .= "   Toko: {$item['umkm_name']}\n";
            $message .= "   Subtotal: Rp " . number_format($itemTotal, 0, ',', '.') . "\n\n";
            $i++;
        }

        $message .= "====================\n";
        $message .= "Total Pembayaran: Rp " . number_format($subtotal, 0, ',', '.') . "\n\n";
        $message .= "Mohon informasi ketersediaan barang dan biaya pengirimannya. Terima kasih.";
        
        $phone = setting('kontak_telepon', '081234567890');
        if (strpos($phone, '0') === 0) {
            $phone = '62' . substr($phone, 1);
        }
        
        $whatsappUrl = "https://wa.me/{$phone}?text=" . urlencode($message);
        
        // 3. Clear cart
        Session::forget('cart');
        
        return redirect()->away($whatsappUrl);
    }
}
