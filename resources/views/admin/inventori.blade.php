<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventori Menu - Fina Berry</title>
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
    </style>
</head>
<body class="hero-gradient min-h-screen">
    <div class="container mx-auto px-6 py-12">
        <div class="flex items-center justify-between mb-12">
            <div class="flex items-center space-x-4">
                <img src="{{ asset('images/logo.jpg') }}" class="w-16 h-16 rounded-full border-2 border-emerald-500/30">
                <div>
                    <h1 class="text-4xl font-bold mb-2">Inventori & Stok</h1>
                    <p class="text-gray-400">Pantau ketersediaan bahan dan menu secara real-time</p>
                </div>
            </div>
            <a href="{{ route('dashboard') }}" class="glass px-6 py-3 rounded-xl font-semibold text-sm flex items-center space-x-2 hover:bg-white/5 transition-all">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($menus as $menu)
                <div class="glass p-8 rounded-[32px] relative overflow-hidden">
                    <div class="flex items-start justify-between mb-6">
                        <div class="flex items-center space-x-4">
                            @if($menu->image)
                                <img src="{{ asset('storage/' . $menu->image) }}" class="w-16 h-16 rounded-2xl object-cover">
                            @else
                                <div class="w-16 h-16 rounded-2xl bg-white/5 flex items-center justify-center">
                                    <i data-lucide="package" class="text-gray-600 w-8 h-8"></i>
                                </div>
                            @endif
                            <div>
                                <h3 class="font-bold text-lg">{{ $menu->name }}</h3>
                                <p class="text-xs text-gray-500 uppercase font-bold tracking-widest">{{ $menu->category }}</p>
                            </div>
                        </div>
                        
                        <div class="bg-{{ $menu->is_available ? 'emerald' : 'red' }}-500/10 p-2 rounded-lg">
                            <i data-lucide="{{ $menu->is_available ? 'check' : 'x' }}" class="text-{{ $menu->is_available ? 'emerald' : 'red' }}-500 w-4 h-4"></i>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-400">Status Ketersediaan</span>
                            <span class="font-bold {{ $menu->is_available ? 'text-emerald-500' : 'text-red-500' }}">
                                {{ $menu->is_available ? 'Tersedia' : 'Habis' }}
                            </span>
                        </div>
                        <div class="w-full bg-white/5 h-2 rounded-full overflow-hidden">
                            <div class="bg-{{ $menu->is_available ? 'emerald' : 'red' }}-500 h-full w-full opacity-50"></div>
                        </div>
                    </div>

                    <a href="{{ route('menu.edit', $menu) }}" class="mt-8 w-full block text-center py-3 rounded-xl bg-white/5 border border-white/10 hover:bg-white/10 transition-all text-xs font-bold uppercase tracking-widest">
                        Perbarui Stok
                    </a>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
