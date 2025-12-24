<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $umkm = auth()->user()->umkm;

        $query = $umkm->orders()->with(['user', 'items.product'])->latest();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(15);

        $stats = [
            'total' => $umkm->orders()->count(),
            'pending' => $umkm->orders()->where('status', 'pending')->count(),
            'completed' => $umkm->orders()->where('status', 'completed')->count(),
            'total_revenue' => $umkm->orders()->where('status', 'completed')->sum('total'),
        ];

        return view('umkm.orders.index', compact('orders', 'stats'));
    }

    public function show(Order $order)
    {
        $umkm = auth()->user()->umkm;

        if ($order->umkm_id !== $umkm->id) {
            abort(403);
        }

        $order->load('items.product.images', 'user');

        return view('umkm.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $umkm = auth()->user()->umkm;

        if ($order->umkm_id !== $umkm->id) {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:pending,paid,processing,shipped,completed,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pesanan diperbarui!');
    }
}
