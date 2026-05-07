<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pesanan - Fina Berry</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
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
        th {
            background: rgba(255, 255, 255, 0.02);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            color: #94a3b8;
            padding: 1.25rem 1.5rem;
        }
        td {
            padding: 1.25rem 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }
    </style>
</head>
<body class="hero-gradient min-h-screen">
    <div class="container mx-auto px-6 py-12">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-12 gap-6">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('images/logo.jpg') }}" class="w-16 h-16 rounded-full border-2 border-emerald-500/30">
                <div>
                    <h1 class="text-4xl font-bold mb-2">Laporan Penjualan</h1>
                    <p class="text-gray-400">Data seluruh transaksi yang terjadi di Warung Fina Berry</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('dashboard') }}" class="glass px-6 py-3 rounded-xl font-semibold text-sm flex items-center space-x-2 hover:bg-white/5 transition-all">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Kembali ke Dashboard</span>
                </a>
            </div>
        </div>

        <div class="glass rounded-[32px] overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Pelanggan / Meja</th>
                        <th>Items</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="font-bold text-emerald-500">#{{ $order->id }}</td>
                            <td>
                                <div class="font-bold text-white">{{ $order->user ? $order->user->name : 'Guest' }}</div>
                                <div class="text-xs text-gray-500 mt-1 uppercase tracking-widest font-bold">Meja {{ $order->table_number }}</div>
                            </td>
                            <td>
                                <div class="space-y-1">
                                    @foreach($order->items as $item)
                                        <div class="text-xs text-gray-400">
                                            <span class="font-bold text-white">{{ $item->quantity }}x</span> {{ $item->menu->name }}
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td>
                                <span class="font-bold text-white">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                            </td>
                            <td>
                                <div class="flex flex-col space-y-1">
                                    <span class="text-[10px] font-bold uppercase tracking-widest {{ $order->status == 'completed' ? 'text-emerald-500' : 'text-yellow-500' }}">
                                        {{ $order->status }}
                                    </span>
                                    <span class="text-[9px] font-bold uppercase tracking-widest {{ $order->payment_status == 'paid' ? 'text-blue-500' : 'text-red-500' }}">
                                        {{ $order->payment_status }}
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="text-sm text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-20 text-center text-gray-500 italic">Belum ada transaksi terekam.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
