<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\Cart\CartService;
use App\Services\Checkout\CheckoutService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected CartService $cartService;
    protected CheckoutService $checkoutService;

    public function __construct(CartService $cartService, CheckoutService $checkoutService)
    {
        $this->cartService = $cartService;
        $this->checkoutService = $checkoutService;
    }

    /**
     * Display the cart contents.
     */
    public function index()
    {
        $cart = $this->cartService->getCart();
        $subtotal = $this->cartService->getSubtotal();
        
        return view('public.cart.index', compact('cart', 'subtotal'));
    }

    /**
     * Add a product to the cart (AJAX).
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $result = $this->cartService->addItem($request->product_id, $request->quantity, false);
        
        if (isset($result['status']) && $result['status'] === 'conflict') {
            return response()->json($result);
        }
        
        if (isset($result['status']) && $result['status'] === 'error') {
            return response()->json($result, 400);
        }

        return response()->json($result);
    }
    
    /**
     * Force replace a product to the cart (AJAX).
     */
    public function replace(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $result = $this->cartService->addItem($request->product_id, $request->quantity, true);
        
        return response()->json($result);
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

        $result = $this->cartService->updateItem($request->product_id, $request->quantity);
        
        if ($result['status'] === 'success') {
            return redirect()->back()->with('success', $result['message']);
        }
        
        return redirect()->back()->with('error', $result['message']);
    }

    /**
     * Remove an item from the cart.
     */
    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required'
        ]);

        $result = $this->cartService->removeItem($request->product_id);

        if ($result['status'] === 'success') {
            return redirect()->back()->with('success', $result['message']);
        }

        return redirect()->back()->with('error', $result['message']);
    }
    
    /**
     * Show checkout form
     */
    public function checkout()
    {
        $cart = $this->cartService->getCart();
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong.');
        }
        
        $subtotal = $this->cartService->getSubtotal();
        
        return view('public.cart.checkout', compact('cart', 'subtotal'));
    }

    /**
     * Process Checkout
     */
    public function processCheckout(Request $request)
    {
        $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        try {
            $buyerData = $request->only(['nama_pembeli', 'telepon', 'alamat', 'catatan']);
            $whatsappUrl = $this->checkoutService->processCheckout($buyerData, $request->session()->getId());
            
            return redirect()->away($whatsappUrl);
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }
}
