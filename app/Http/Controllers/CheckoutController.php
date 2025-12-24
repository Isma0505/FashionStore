<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Umkm;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = auth()->user()->getOrCreateCart();
        $cart->load('items.product.images', 'items.product.umkm');

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong!');
        }

        // Get unique UMKMs from cart
        $umkmIds = $cart->items->pluck('product.umkm_id')->unique();

        // If specific UMKM selected for checkout
        $umkmId = $request->query('umkm');
        if ($umkmId) {
            $items = $cart->items->filter(fn($item) => $item->product->umkm_id == $umkmId);
            $umkm = Umkm::find($umkmId);
        } else {
            // Default to first UMKM's items
            $firstUmkmId = $umkmIds->first();
            $items = $cart->items->filter(fn($item) => $item->product->umkm_id == $firstUmkmId);
            $umkm = Umkm::find($firstUmkmId);
        }

        $total = $items->sum(fn($item) => $item->product->harga * $item->quantity);

        return view('checkout.index', compact('items', 'umkm', 'total', 'cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'umkm_id' => 'required|exists:umkms,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'payment_method' => 'required|in:qris,ewallet,transfer',
            'notes' => 'nullable|string',
        ]);

        $cart = auth()->user()->getOrCreateCart();
        $cart->load('items.product');

        // Get items for this UMKM
        $items = $cart->items->filter(fn($item) => $item->product->umkm_id == $request->umkm_id);

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Tidak ada produk dari UMKM ini di keranjang!');
        }

        $total = $items->sum(fn($item) => $item->product->harga * $item->quantity);

        // Create order
        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => auth()->id(),
            'umkm_id' => $request->umkm_id,
            'total' => $total,
            'status' => 'pending',
            'payment_method' => $request->payment_method,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'shipping_address' => $request->shipping_address,
            'notes' => $request->notes,
        ]);

        // Create order items
        foreach ($items as $item) {
            $order->items()->create([
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->harga,
            ]);

            // Reduce stock
            $item->product->decrement('stok', $item->quantity);
        }

        // Remove items from cart
        $cart->items()->whereIn('id', $items->pluck('id'))->delete();

        // Get UMKM for WhatsApp
        $umkm = Umkm::find($request->umkm_id);

        return redirect()->route('checkout.success', ['order' => $order, 'redirect_wa' => true]);
    }

    public function success(Order $order)
    {
        // Check ownership
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load('items.product', 'umkm');

        // Build WhatsApp message
        $message = $this->buildWhatsAppMessage($order);
        $waNumber = preg_replace('/[^0-9]/', '', $order->umkm->kontak);
        if (substr($waNumber, 0, 1) === '0') {
            $waNumber = '62' . substr($waNumber, 1);
        }
        $waUrl = "https://wa.me/{$waNumber}?text=" . urlencode($message);

        return view('checkout.success', compact('order', 'waUrl'));
    }

    private function buildWhatsAppMessage(Order $order): string
    {
        $paymentLabels = [
            'qris' => 'QRIS',
            'ewallet' => 'E-Wallet',
            'transfer' => 'Transfer Bank',
        ];

        $message = "🛒 *PESANAN BARU*\n";
        $message .= "━━━━━━━━━━━━━━━\n";
        $message .= "No. Order: {$order->order_number}\n\n";

        $message .= "*Detail Pesanan:*\n";
        foreach ($order->items as $item) {
            $subtotal = number_format($item->price * $item->quantity, 0, ',', '.');
            $message .= "• {$item->product->nama}\n";
            $message .= "  {$item->quantity} x Rp " . number_format($item->price, 0, ',', '.') . " = Rp {$subtotal}\n";
        }

        $message .= "\n*Total: Rp " . number_format($order->total, 0, ',', '.') . "*\n\n";

        $message .= "*Metode Pembayaran:*\n";
        $message .= $paymentLabels[$order->payment_method] ?? $order->payment_method;
        $message .= "\n\n";

        $message .= "*Data Pemesan:*\n";
        $message .= "Nama: {$order->customer_name}\n";
        $message .= "No. HP: {$order->customer_phone}\n";
        $message .= "Alamat: {$order->shipping_address}\n";

        if ($order->notes) {
            $message .= "\n*Catatan:*\n{$order->notes}\n";
        }

        $message .= "\n━━━━━━━━━━━━━━━\n";
        $message .= "Mohon konfirmasi pesanan ini. Terima kasih! 🙏";

        return $message;
    }
}
