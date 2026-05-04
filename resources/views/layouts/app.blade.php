<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Warung Fina Berry')</title>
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
            transition: background-color 0.5s ease, color 0.5s ease;
        }
        body.light-mode {
            background-color: #fdfdfd !important;
            color: #1e1b4b;
        }
        .hero-gradient {
            background-image: radial-gradient(circle at 10% 10%, rgba(16, 185, 129, 0.15) 0%, transparent 40%),
                              radial-gradient(circle at 90% 90%, rgba(16, 185, 129, 0.05) 0%, transparent 40%);
            transition: background-image 0.5s ease;
        }
        body.light-mode .hero-gradient {
            background-image: radial-gradient(circle at 10% 10%, rgba(16, 185, 129, 0.08) 0%, transparent 60%);
        }
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            transition: all 0.5s ease;
        }
        body.light-mode .glass {
            background: rgba(0, 0, 0, 0.02);
            border-color: rgba(0, 0, 0, 0.05);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.05);
            color: #1e1b4b;
        }
        body.light-mode .text-gray-400 { color: #64748b; }
        body.light-mode .from-white { --tw-gradient-from: #1e1b4b !important; }
        body.light-mode .to-gray-400 { --tw-gradient-to: #475569 !important; }
        
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 50%;
            width: 0;
            height: 2px;
            background: #10b981;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        .nav-link:hover { color: white; }
        body.light-mode .nav-link:hover { color: #10b981; }
        .nav-link:hover::after, .nav-link.active::after { width: 100%; }
        .nav-link.active { color: #10b981; }
        
        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .btn-primary:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 15px 30px -10px rgba(16, 185, 129, 0.5);
        }
        .btn-secondary {
            border: 1px solid rgba(255, 255, 255, 0.15);
            transition: all 0.4s ease;
        }
        body.light-mode .btn-secondary { border-color: rgba(0, 0, 0, 0.1); }
        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateY(-4px);
        }
        body.light-mode .btn-secondary:hover { background: rgba(0, 0, 0, 0.05); }

        @keyframes floating {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(1deg); }
        }
        .floating { animation: floating 6s ease-in-out infinite; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up { animation: fadeInUp 0.8s ease-out forwards; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
    </style>
    @yield('styles')
</head>
<body class="hero-gradient min-h-screen">
    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.body.classList.add('light-mode');
        }
    </script>

    <!-- Navbar -->
    <nav class="container mx-auto px-6 py-8 flex items-center justify-between relative z-50">
        <div class="flex items-center space-x-3">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo Fina Berry" class="w-12 h-12 rounded-full border-2 border-emerald-500/30 shadow-lg shadow-emerald-500/20 object-cover">
            <div class="flex flex-col leading-none">
                <span class="text-2xl font-bold tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-white to-gray-400">Fina Berry</span>
                @if(session('table_number'))
                    <span class="text-[10px] text-emerald-500 font-bold uppercase tracking-widest mt-1">Meja {{ session('table_number') }}</span>
                @endif
            </div>
        </div>

        <div class="hidden lg:flex items-center space-x-10">
            <a href="{{ route('beranda') }}" class="nav-link {{ Route::is('beranda') ? 'active' : '' }} font-medium">Beranda</a>
            
            @if(session('table_number') || (Auth::check() && in_array(Auth::user()->role, ['user', 'admin'])))
                <a href="{{ route('menu.list') }}" class="nav-link {{ Route::is('menu.list') ? 'active' : 'text-gray-400' }} font-medium">Menu</a>
                <a href="{{ route('pemesanan.index') }}" class="nav-link {{ Route::is('pemesanan.index') ? 'active' : 'text-gray-400' }} font-medium">Pemesanan</a>
            @endif

            @if(Auth::check() && Auth::user()->role == 'kasir')
                <a href="{{ route('kasir.index') }}" class="nav-link {{ Route::is('kasir.index') ? 'active' : 'text-gray-400' }} font-medium">Pesanan Masuk</a>
            @endif

            @if(Auth::check() && Auth::user()->role == 'admin')
                <a href="{{ route('menu.index') }}" class="nav-link {{ Route::is('menu.index') ? 'active' : 'text-gray-400' }} font-medium">Kelola Menu</a>
                <a href="{{ route('dashboard') }}" class="nav-link {{ Route::is('dashboard') ? 'active' : 'text-gray-400' }} font-medium">Dashboard</a>
            @endif
        </div>

        <div class="flex items-center space-x-6">
            <button id="theme-toggle" class="text-gray-400 hover:text-white transition-colors p-2 glass rounded-lg">
                <i data-lucide="sun" class="w-5 h-5"></i>
            </button>
            <a href="{{ route('menu.list') }}" class="text-gray-400 hover:text-white transition-colors p-2 glass rounded-lg relative">
                <i data-lucide="shopping-cart" class="w-5 h-5"></i>
            </a>
            
            @auth
                <div class="flex items-center space-x-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-bold text-white leading-none">{{ Auth::user()->name }}</p>
                        <p class="text-[9px] text-emerald-500 uppercase tracking-widest font-bold mt-1">{{ Auth::user()->role }}</p>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-gray-400 hover:text-red-400 transition-colors p-2 glass rounded-lg">
                            <i data-lucide="log-out" class="w-5 h-5"></i>
                        </button>
                    </form>
                </div>
            @else
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="text-gray-400 hover:text-white transition-colors font-medium">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-emerald-500 hover:bg-emerald-600 text-white px-6 py-2.5 rounded-xl font-bold transition-all shadow-lg shadow-emerald-500/20">Daftar</a>
                </div>
            @endauth
        </div>
    </nav>

    @yield('content')

    <script>
        lucide.createIcons();

        // Theme Toggle Logic
        const themeToggle = document.getElementById('theme-toggle');
        const body = document.body;
        const icon = themeToggle.querySelector('i');

        themeToggle.addEventListener('click', () => {
            body.classList.toggle('light-mode');
            
            if (body.classList.contains('light-mode')) {
                localStorage.setItem('theme', 'light');
                icon.setAttribute('data-lucide', 'moon');
            } else {
                localStorage.setItem('theme', 'dark');
                icon.setAttribute('data-lucide', 'sun');
            }
            lucide.createIcons();
        });

        // Initialize icon on load
        if (body.classList.contains('light-mode')) {
            icon.setAttribute('data-lucide', 'moon');
            lucide.createIcons();
        }
    </script>
    @yield('scripts')
</body>
</html>
