<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $this->getCart($request);
        return view('public.cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = $this->getOrCreateCart($request);
        $product = Product::findOrFail($request->product_id);

        $cartItem = $cart->items()->where('product_id', $product->id)->first();

        if ($cartItem) {
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $request->quantity,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = $this->getCart($request);
        if ($cart && $cartItem->cart_id === $cart->id) {
            $cartItem->quantity = $request->quantity;
            $cartItem->save();
        }

        return redirect()->route('cart.index');
    }

    public function remove(Request $request, CartItem $cartItem)
    {
        $cart = $this->getCart($request);
        if ($cart && $cartItem->cart_id === $cart->id) {
            $cartItem->delete();
        }

        return redirect()->route('cart.index')->with('success', 'Produk dihapus dari keranjang.');
    }

    private function getCart(Request $request)
    {
        if (Auth::check()) {
            return Cart::with('items.product')->where('user_id', Auth::id())->first();
        }

        $sessionId = $request->session()->getId();
        return Cart::with('items.product')->where('session_id', $sessionId)->first();
    }

    private function getOrCreateCart(Request $request)
    {
        $cart = $this->getCart($request);

        if (!$cart) {
            if (Auth::check()) {
                $cart = Cart::create(['user_id' => Auth::id()]);
            } else {
                $cart = Cart::create(['session_id' => $request->session()->getId()]);
            }
        }

        return $cart;
    }
}
