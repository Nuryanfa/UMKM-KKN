<?php

namespace App\Services\WhatsApp;

use App\Models\Order;
use App\Models\Umkm;

class WhatsAppService
{
    /**
     * Generate WhatsApp order message URL.
     * 
     * @param Order $order
     * @param array $cartItems
     * @return string
     */
    public function generateOrderUrl(Order $order, array $cartItems): string
    {
        // Get the UMKM from the first item
        $firstItem = reset($cartItems);
        $umkm = Umkm::find($firstItem['umkm_id']);
        
        $umkmName = $umkm ? $umkm->nama_umkm : 'UMKM Desa Mandiri';
        
        $phone = $umkm ? $umkm->whatsapp : config('umkm.whatsapp.default_number');
        $countryCode = config('umkm.whatsapp.country_code', '62');
        
        // Format phone number
        if (strpos($phone, '0') === 0) {
            $phone = $countryCode . substr($phone, 1);
        }

        // Build Order Items text
        $itemsText = "";
        foreach ($cartItems as $item) {
            $itemsText .= "• {$item['name']} x{$item['quantity']}\n";
        }
        $itemsText = trim($itemsText);

        $template = config('umkm.whatsapp.message_template');
        $message = str_replace(
            ['[UMKM_NAME]', '[ORDER_ITEMS]', '[BUYER_NAME]', '[BUYER_ADDRESS]', '[BUYER_NOTES]'],
            [$umkmName, $itemsText, $order->name, $order->address, $order->notes ?? '-'],
            $template
        );

        return "https://wa.me/{$phone}?text=" . urlencode($message);
    }
}
