<?php

namespace App\Services\Cart;

use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartService
{
    /**
     * Retrieve the current cart from session.
     */
    public function getCart(): array
    {
        return Session::get('cart', []);
    }

    /**
     * Calculate subtotal of the cart.
     */
    public function getSubtotal(): float
    {
        $cart = $this->getCart();
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        return $subtotal;
    }

    /**
     * Add item to cart. Returns a result array to handle business logic.
     * 
     * @param int $productId
     * @param int $quantity
     * @param bool $forceReplace
     * @return array
     */
    public function addItem(int $productId, int $quantity, bool $forceReplace = false): array
    {
        $product = Product::with('umkm')->findOrFail($productId);
        
        // Business Rule: Product must be active
        if (!$product->is_active) {
            return [
                'status' => 'error',
                'message' => 'Produk tidak aktif dan tidak dapat dipesan.'
            ];
        }

        $cart = $this->getCart();
        
        // Business Rule: Single UMKM per cart
        if (!empty($cart)) {
            // Get the UMKM ID of the first item in the cart
            $firstItem = reset($cart);
            $currentUmkmId = $firstItem['umkm_id'] ?? null;
            
            if ($currentUmkmId && $currentUmkmId !== $product->umkm_id) {
                if (!$forceReplace) {
                    return [
                        'status' => 'conflict',
                        'new_umkm' => $product->umkm ? $product->umkm->nama_umkm : 'UMKM Lain',
                        'current_umkm' => $firstItem['umkm_name']
                    ];
                }
                
                // Force replace: Clear cart
                $cart = [];
            }
        }
        
        $cartKey = 'product_' . $product->id;
        
        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'id' => $product->id,
                'name' => $product->nama_produk,
                'price' => $product->harga,
                'quantity' => $quantity,
                'image' => $product->foto_produk,
                'umkm_id' => $product->umkm_id,
                'umkm_name' => $product->umkm ? $product->umkm->nama_umkm : '-',
                'slug' => $product->slug
            ];
        }
        
        Session::put('cart', $cart);
        
        return [
            'status' => 'success',
            'message' => 'Produk berhasil ditambahkan ke keranjang.'
        ];
    }

    /**
     * Update cart item quantity.
     */
    public function updateItem(int $productId, int $quantity): array
    {
        $cart = $this->getCart();
        $cartKey = 'product_' . $productId;

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] = $quantity;
            Session::put('cart', $cart);
            return ['status' => 'success', 'message' => 'Keranjang diperbarui.'];
        }
        
        return ['status' => 'error', 'message' => 'Produk tidak ditemukan di keranjang.'];
    }

    /**
     * Remove item from cart.
     */
    public function removeItem(int $productId): array
    {
        $cart = $this->getCart();
        $cartKey = 'product_' . $productId;

        if (isset($cart[$cartKey])) {
            unset($cart[$cartKey]);
            Session::put('cart', $cart);
            return ['status' => 'success', 'message' => 'Produk dihapus dari keranjang.'];
        }

        return ['status' => 'error', 'message' => 'Produk tidak ditemukan.'];
    }

    /**
     * Clear the cart.
     */
    public function clearCart(): void
    {
        Session::forget('cart');
    }
}
