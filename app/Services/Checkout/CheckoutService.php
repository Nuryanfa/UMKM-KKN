<?php

namespace App\Services\Checkout;

use App\Services\Cart\CartService;
use App\Services\Order\OrderService;
use App\Services\WhatsApp\WhatsAppService;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    protected CartService $cartService;
    protected OrderService $orderService;
    protected WhatsAppService $whatsappService;

    public function __construct(
        CartService $cartService, 
        OrderService $orderService,
        WhatsAppService $whatsappService
    ) {
        $this->cartService = $cartService;
        $this->orderService = $orderService;
        $this->whatsappService = $whatsappService;
    }

    /**
     * Process the complete checkout flow.
     * 
     * @param array $buyerData
     * @param string $sessionId
     * @return string WhatsApp URL
     * @throws ValidationException
     */
    public function processCheckout(array $buyerData, string $sessionId): string
    {
        $cartItems = $this->cartService->getCart();

        if (empty($cartItems)) {
            throw ValidationException::withMessages([
                'cart' => 'Keranjang belanja Anda kosong.'
            ]);
        }

        $subtotal = $this->cartService->getSubtotal();

        // 1. Create Order
        $order = $this->orderService->createOrder($buyerData, $cartItems, $subtotal, $sessionId);

        // 2. Generate WhatsApp URL
        $whatsappUrl = $this->whatsappService->generateOrderUrl($order, $cartItems);

        // 3. Clear Cart
        $this->cartService->clearCart();

        // 4. Update order status to wa_generated
        $order->update(['status' => 'wa_generated']);

        return $whatsappUrl;
    }
}
