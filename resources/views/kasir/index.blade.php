<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir - Fina Berry</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/logo.jpg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #170c27 !important;
            color: white;
            overflow-x: hidden;
        }
        .hero-gradient {
            background-image: radial-gradient(circle at 10% 10%, rgba(16, 185, 129, 0.05) 0%, transparent 40%),
                              radial-gradient(circle at 90% 90%, rgba(16, 185, 129, 0.02) 0%, transparent 40%);
        }
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .order-card {
            transition: all 0.3s ease;
        }
        .order-card:hover {
            background: rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="hero-gradient min-h-screen">
    <div class="container mx-auto px-6 py-12">
        <!-- Header -->
        <header class="flex flex-col md:flex-row md:items-center justify-between mb-12 gap-6">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('images/logo.jpg') }}" class="w-16 h-16 rounded-full border-2 border-emerald-500/30">
                <div>
                    <h1 class="text-4xl font-bold">Dashboard Kasir</h1>
                    <p class="text-gray-400">Kelola pesanan pelanggan Warung Fina Berry</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('beranda') }}" class="glass px-6 py-3 rounded-xl font-bold text-sm hover:bg-white/5 transition-all">Kembali</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500/10 text-red-500 px-6 py-3 rounded-xl font-bold text-sm hover:bg-red-500/20 transition-all border border-red-500/20">Keluar</button>
                </form>
            </div>
        </header>

        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-500 p-6 rounded-3xl mb-12 flex items-center space-x-4">
                <i data-lucide="check-circle" class="w-6 h-6"></i>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
            @foreach($orders as $order)
                <div class="glass p-8 rounded-[40px] order-card">
                    <div class="flex items-center justify-between mb-8">
                        <div class="flex items-center space-x-4">
                            <div class="bg-white/5 p-4 rounded-2xl">
                                <i data-lucide="hash" class="text-gray-500 w-6 h-6"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold">Order #{{ $order->id }}</h3>
                                <p class="text-xs text-gray-500 uppercase tracking-widest font-bold">Meja {{ $order->table_number }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-400">{{ $order->created_at->format('H:i') }}</p>
                            <p class="text-xs text-gray-500">{{ $order->created_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    <!-- Items -->
                    <div class="space-y-4 mb-8">
                        @foreach($order->items as $item)
                            <div class="flex items-center justify-between p-4 bg-white/5 rounded-2xl border border-white/5">
                                <div class="flex items-center space-x-4">
                                    <span class="bg-emerald-500 text-white w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold">{{ $item->quantity }}</span>
                                    <span class="font-bold">{{ $item->menu->name }}</span>
                                </div>
                                <span class="text-gray-400 text-sm">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col md:flex-row items-center justify-between pt-8 border-t border-white/5 gap-6">
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-widest font-bold mb-1">Total Transaksi</p>
                            <p class="text-2xl font-bold text-emerald-400">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                        </div>

                        <div class="flex items-center space-x-3 w-full md:w-auto">
                            <!-- Status Update -->
                            <form action="{{ route('kasir.updateStatus', $order) }}" method="POST" class="flex-1 md:flex-none">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : 'text-gray-900' }}>Diproses</option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                            </form>

                            <!-- Payment Confirm -->
                            @if($order->payment_status == 'unpaid')
                                <form action="{{ route('kasir.confirmPayment', $order) }}" method="POST" class="flex flex-col md:flex-row items-center space-y-2 md:space-y-0 md:space-x-2">
                                    @csrf
                                    <select name="payment_method" required class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-sm font-bold text-white focus:outline-none focus:border-emerald-500 transition-all">
                                        <option value="" disabled selected>Pilih Metode</option>
                                        <option value="Tunai">Tunai</option>
                                        <option value="QRIS">QRIS</option>
                                    </select>
                                    <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg shadow-emerald-500/20 transition-all active:scale-95 whitespace-nowrap">
                                        Bayar
                                    </button>
                                </form>
                            @else
                                <div class="px-6 py-3 rounded-xl bg-emerald-500/10 text-emerald-500 font-bold text-sm border border-emerald-500/20 whitespace-nowrap">
                                    LUNAS ({{ $order->payment_method }})
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
