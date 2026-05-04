<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    public function index()
    {
        $orders = Order::with(['user', 'items.menu'])->latest()->get();
        return view('kasir.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Status pesanan #' . $order->id . ' diperbarui.');
    }

    public function confirmPayment(Request $request, Order $order)
    {
        $order->update([
            'payment_status' => 'paid',
            'payment_method' => $request->payment_method
        ]);
        return back()->with('success', 'Pembayaran pesanan #' . $order->id . ' via ' . $request->payment_method . ' telah dikonfirmasi.');
    }
}
