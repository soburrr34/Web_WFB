<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_orders' => Order::count(),
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total_price'),
            'total_menu' => Menu::count(),
            'total_users' => User::count(),
        ];

        $recentOrders = Order::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }

    public function laporan()
    {
        $orders = Order::with(['user', 'items.menu'])->latest()->get();
        return view('admin.laporan', compact('orders'));
    }

    public function inventori()
    {
        $menus = Menu::all();
        return view('admin.inventori', compact('menus'));
    }

    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }
}
