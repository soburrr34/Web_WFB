<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu - Fina Berry</title>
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
        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -10px rgba(16, 185, 129, 0.5);
        }
        .table-container {
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.05);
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
        tr:hover td {
            background: rgba(255, 255, 255, 0.01);
        }
    </style>
</head>
<body class="hero-gradient min-h-screen">
    <div class="container mx-auto px-6 py-12">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-12 gap-6">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('images/logo.jpg') }}" class="w-16 h-16 rounded-full border-2 border-emerald-500/30">
                <div>
                    <h1 class="text-4xl font-bold mb-2">Kelola Menu</h1>
                    <p class="text-gray-400">Daftar semua hidangan yang tersedia di Warung Fina Berry</p>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <a href="{{ route('beranda') }}" class="glass px-6 py-3 rounded-xl font-semibold text-sm flex items-center space-x-2 hover:bg-white/5 transition-all">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Kembali</span>
                </a>
                <a href="{{ route('menu.create') }}" class="btn-primary px-6 py-3 rounded-xl font-semibold text-sm flex items-center space-x-2 text-white">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    <span>Tambah Menu</span>
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-500 p-4 rounded-2xl mb-8 flex items-center space-x-3">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Menu Table -->
        <div class="table-container glass">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menus as $menu)
                        <tr>
                            <td>
                                @if($menu->image)
                                    <img src="{{ asset('storage/' . $menu->image) }}" class="w-16 h-16 rounded-xl object-cover shadow-lg">
                                @else
                                    <div class="w-16 h-16 rounded-xl bg-white/5 flex items-center justify-center">
                                        <i data-lucide="image" class="text-gray-600 w-6 h-6"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="font-bold text-white text-lg">{{ $menu->name }}</div>
                                <div class="text-xs text-gray-500 mt-1 max-w-xs truncate">{{ $menu->description }}</div>
                            </td>
                            <td>
                                <span class="px-3 py-1 rounded-full bg-blue-500/10 text-blue-400 text-xs font-bold uppercase tracking-wider">
                                    {{ $menu->category }}
                                </span>
                            </td>
                            <td>
                                <span class="font-bold text-emerald-400">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                            </td>
                            <td>
                                @if($menu->is_available)
                                    <span class="flex items-center space-x-2 text-emerald-500">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                        <span class="text-xs font-bold uppercase">Tersedia</span>
                                    </span>
                                @else
                                    <span class="flex items-center space-x-2 text-red-500">
                                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                        <span class="text-xs font-bold uppercase">Habis</span>
                                    </span>
                                @endif
                            </td>
                            <td class="text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('menu.edit', $menu) }}" class="p-2.5 rounded-lg bg-blue-500/10 text-blue-400 hover:bg-blue-500 hover:text-white transition-all">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                    <form action="{{ route('menu.destroy', $menu) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2.5 rounded-lg bg-red-500/10 text-red-400 hover:bg-red-500 hover:text-white transition-all">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-20 text-center text-gray-500">
                                <i data-lucide="package-open" class="w-12 h-12 mx-auto mb-4 opacity-20"></i>
                                <p>Belum ada menu yang ditambahkan.</p>
                            </td>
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
