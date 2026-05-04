<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Fina Berry</title>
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
        .stat-card {
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.05);
        }
        .sidebar-link.active {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border-right: 3px solid #10b981;
        }
    </style>
</head>
<body class="hero-gradient min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-72 glass border-r border-white/5 flex flex-col hidden lg:flex">
        <div class="p-8 flex items-center space-x-3">
            <img src="{{ asset('images/logo.jpg') }}" class="w-10 h-10 rounded-full border border-emerald-500/30">
            <span class="font-bold text-xl tracking-tight">Admin Panel</span>
        </div>

        <nav class="flex-1 px-4 py-4 space-y-2">
            <a href="{{ route('dashboard') }}" class="sidebar-link active flex items-center space-x-3 px-4 py-3 rounded-xl transition-all">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                <span class="font-medium">Dashboard</span>
            </a>
            <a href="{{ route('menu.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all">
                <i data-lucide="utensils" class="w-5 h-5"></i>
                <span class="font-medium">Kelola Menu</span>
            </a>
            <a href="{{ route('laporan') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all">
                <i data-lucide="file-text" class="w-5 h-5"></i>
                <span class="font-medium">Laporan</span>
            </a>
            <a href="{{ route('inventori') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all">
                <i data-lucide="package" class="w-5 h-5"></i>
                <span class="font-medium">Inventori</span>
            </a>
            <a href="{{ route('admin.users') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all">
                <i data-lucide="users" class="w-5 h-5"></i>
                <span class="font-medium">Manajemen User</span>
            </a>
        </nav>

        <div class="p-8 border-t border-white/5">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center space-x-3 text-red-400 hover:text-red-300 transition-colors">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    <span class="font-bold">Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 lg:p-12 overflow-y-auto">
        <header class="flex items-center justify-between mb-12">
            <div>
                <h1 class="text-3xl font-bold">Selamat Datang, Admin</h1>
                <p class="text-gray-400 mt-1">Berikut ringkasan performa Warung Fina Berry hari ini.</p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-right hidden md:block">
                    <p class="font-bold text-white">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-emerald-500 uppercase font-bold tracking-widest">Administrator</p>
                </div>
                <img src="https://ui-avatars.com/api/?name=Admin&background=10b981&color=fff" class="w-12 h-12 rounded-2xl shadow-lg">
            </div>
        </header>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
            <div class="glass p-8 rounded-[32px] stat-card">
                <div class="bg-emerald-500/10 w-12 h-12 rounded-2xl flex items-center justify-center text-emerald-500 mb-6">
                    <i data-lucide="shopping-cart" class="w-6 h-6"></i>
                </div>
                <p class="text-gray-400 text-sm font-medium">Total Pesanan</p>
                <h3 class="text-3xl font-bold mt-1">{{ $stats['total_orders'] }}</h3>
            </div>
            <div class="glass p-8 rounded-[32px] stat-card">
                <div class="bg-blue-500/10 w-12 h-12 rounded-2xl flex items-center justify-center text-blue-500 mb-6">
                    <i data-lucide="dollar-sign" class="w-6 h-6"></i>
                </div>
                <p class="text-gray-400 text-sm font-medium">Total Pendapatan</p>
                <h3 class="text-3xl font-bold mt-1">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h3>
            </div>
            <div class="glass p-8 rounded-[32px] stat-card">
                <div class="bg-purple-500/10 w-12 h-12 rounded-2xl flex items-center justify-center text-purple-500 mb-6">
                    <i data-lucide="book-open" class="w-6 h-6"></i>
                </div>
                <p class="text-gray-400 text-sm font-medium">Jumlah Menu</p>
                <h3 class="text-3xl font-bold mt-1">{{ $stats['total_menu'] }}</h3>
            </div>
            <div class="glass p-8 rounded-[32px] stat-card">
                <div class="bg-orange-500/10 w-12 h-12 rounded-2xl flex items-center justify-center text-orange-500 mb-6">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <p class="text-gray-400 text-sm font-medium">Pengguna Terdaftar</p>
                <h3 class="text-3xl font-bold mt-1">{{ $stats['total_users'] }}</h3>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-12">
            <!-- Recent Orders -->
            <div class="xl:col-span-2 glass rounded-[40px] p-8">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-2xl font-bold">Pesanan Terakhir</h2>
                    <a href="{{ route('laporan') }}" class="text-emerald-500 text-sm font-bold hover:underline">Lihat Semua</a>
                </div>
                <div class="space-y-6">
                    @forelse($recentOrders as $order)
                        <div class="flex items-center justify-between p-4 bg-white/5 rounded-2xl border border-white/5">
                            <div class="flex items-center space-x-4">
                                <div class="bg-white/5 p-3 rounded-xl">
                                    <i data-lucide="hash" class="text-gray-500 w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="font-bold">#{{ $order->id }} - {{ $order->user ? $order->user->name : 'Meja ' . $order->table_number }}</p>
                                    <p class="text-xs text-gray-500">{{ $order->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-emerald-400">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                                <p class="text-[10px] uppercase font-bold tracking-widest {{ $order->status == 'completed' ? 'text-emerald-500' : 'text-yellow-500' }}">
                                    {{ $order->status }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500 py-12">Belum ada pesanan masuk.</p>
                    @endforelse
                </div>
            </div>

            <!-- Quick Links -->
            <div class="glass rounded-[40px] p-8">
                <h2 class="text-2xl font-bold mb-8">Aksi Cepat</h2>
                <div class="grid grid-cols-1 gap-4">
                    <a href="{{ route('menu.create') }}" class="flex items-center justify-between p-6 bg-emerald-500/10 border border-emerald-500/20 rounded-2xl hover:bg-emerald-500/20 transition-all group">
                        <div class="flex items-center space-x-4">
                            <i data-lucide="plus-circle" class="text-emerald-500 w-6 h-6"></i>
                            <span class="font-bold">Tambah Menu</span>
                        </div>
                        <i data-lucide="chevron-right" class="text-emerald-500 w-5 h-5 opacity-0 group-hover:opacity-100 transition-all"></i>
                    </a>
                    <a href="{{ route('admin.users') }}" class="flex items-center justify-between p-6 bg-blue-500/10 border border-blue-500/20 rounded-2xl hover:bg-blue-500/20 transition-all group">
                        <div class="flex items-center space-x-4">
                            <i data-lucide="user-plus" class="text-blue-500 w-6 h-6"></i>
                            <span class="font-bold">Daftar Pengguna</span>
                        </div>
                        <i data-lucide="chevron-right" class="text-blue-500 w-5 h-5 opacity-0 group-hover:opacity-100 transition-all"></i>
                    </a>
                </div>
            </div>
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
