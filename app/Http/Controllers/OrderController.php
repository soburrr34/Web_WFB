<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        // Untuk User: Lihat riwayat pesanan mereka
        // Untuk Admin/Kasir: Lihat semua pesanan (antrean)
        $orders = Order::with('items.menu')
            ->when(auth()->user() && auth()->user()->role == 'user', function($q) {
                return $q->where('user_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('pemesanan.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $totalPrice = 0;
            $items = [];

            foreach ($request->items as $item) {
                $menu = Menu::findOrFail($item['menu_id']);
                $subtotal = $menu->price * $item['quantity'];
                $totalPrice += $subtotal;

                $items[] = [
                    'menu_id' => $menu->id,
                    'quantity' => $item['quantity'],
                    'price' => $menu->price,
                ];
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'table_number' => session('table_number'),
                'total_price' => $totalPrice,
                'status' => 'pending',
                'payment_status' => 'unpaid',
            ]);

            foreach ($items as $item) {
                $order->items()->create($item);
            }

            DB::commit();

            return redirect()->route('pemesanan.index')->with('success', 'Pesanan Anda berhasil dikirim! Silakan tunggu konfirmasi kasir.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memproses pesanan: ' . $e->getMessage());
        }
    }
}
