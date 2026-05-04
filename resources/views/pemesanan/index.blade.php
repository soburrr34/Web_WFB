@extends('layouts.app')

@section('title', 'Pesanan Saya - Fina Berry')

@section('styles')
    <style>
        .order-card {
            border-radius: 32px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 10px;
            font-bold: true;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
    </style>
@endsection

@section('content')
    <div class="container mx-auto px-6 py-12">
        <div class="flex items-center justify-between mb-12">
            <div>
                <h1 class="text-4xl font-bold mb-2">Riwayat Pesanan</h1>
                <p class="text-gray-400">Pantau status pesanan dan pembayaran Anda</p>
            </div>
            <a href="{{ route('menu.list') }}" class="glass px-6 py-3 rounded-xl font-semibold text-sm flex items-center space-x-2 hover:bg-white/5 transition-all">
                <i data-lucide="plus" class="w-4 h-4 text-emerald-500"></i>
                <span>Pesan Lagi</span>
            </a>
        </div>

        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-500 p-6 rounded-[32px] mb-12 flex items-center justify-between animate-fade-in">
                <div class="flex items-center space-x-4">
                    <div class="bg-emerald-500 p-2 rounded-full">
                        <i data-lucide="check" class="text-white w-4 h-4"></i>
                    </div>
                    <div>
                        <p class="font-bold">Berhasil!</p>
                        <p class="text-sm opacity-80">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <div class="space-y-6">
            @forelse($orders as $order)
                <div class="order-card glass p-8">
                    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
                        <div class="flex items-center space-x-4">
                            <div class="bg-white/5 p-4 rounded-2xl">
                                <i data-lucide="hash" class="text-gray-500 w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold">Order #{{ $order->id }}</h3>
                                <p class="text-xs text-gray-500 uppercase tracking-widest">{{ $order->created_at->format('d M Y, H:i') }}</p>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-3">
                            @if($order->status == 'pending')
                                <span class="bg-yellow-500/10 text-yellow-500 status-badge">Menunggu</span>
                            @elseif($order->status == 'processing')
                                <span class="bg-blue-500/10 text-blue-500 status-badge">Diproses</span>
                            @elseif($order->status == 'completed')
                                <span class="bg-emerald-500/10 text-emerald-500 status-badge">Selesai</span>
                            @else
                                <span class="bg-red-500/10 text-red-500 status-badge">Dibatalkan</span>
                            @endif

                            @if($order->payment_status == 'paid')
                                <span class="bg-emerald-500 text-white status-badge">Lunas</span>
                            @else
                                <span class="bg-red-500/20 text-red-400 status-badge border border-red-500/30">Belum Bayar</span>
                            @endif
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-8">
                        @foreach($order->items as $item)
                            <div class="flex items-center space-x-4 bg-white/5 p-4 rounded-2xl border border-white/5">
                                @if($item->menu->image)
                                    <img src="{{ asset('storage/' . $item->menu->image) }}" class="w-14 h-14 rounded-xl object-cover">
                                @else
                                    <div class="w-14 h-14 rounded-xl bg-white/10 flex items-center justify-center">
                                        <i data-lucide="utensils" class="text-gray-600 w-6 h-6"></i>
                                    </div>
                                @endif
                                <div>
                                    <h4 class="font-bold text-sm">{{ $item->menu->name }}</h4>
                                    <p class="text-xs text-gray-400">{{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex items-center justify-between pt-8 border-t border-white/5">
                        <div class="flex items-center space-x-2">
                            <i data-lucide="map-pin" class="text-emerald-500 w-4 h-4"></i>
                            <span class="text-sm font-bold text-gray-400 uppercase tracking-widest">Meja {{ $order->table_number }}</span>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-500 uppercase tracking-widest font-bold">Total Pembayaran</p>
                            <p class="text-2xl font-bold text-emerald-400">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="py-32 text-center glass rounded-[40px]">
                    <div class="bg-white/5 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i data-lucide="clipboard-list" class="w-10 h-10 text-gray-600"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Belum ada pesanan</h3>
                    <p class="text-gray-400 mb-8">Anda belum melakukan pemesanan apa pun hari ini.</p>
                    <a href="{{ route('menu.list') }}" class="btn-primary px-8 py-4 rounded-2xl font-bold text-white inline-block">
                        Lihat Menu Sekarang
                    </a>
                </div>
            @endforelse
        </div>
    </div>
@endsection
