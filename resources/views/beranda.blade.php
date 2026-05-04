@extends('layouts.app')

@section('title', 'Fina Berry - Pesan Makanan Favorit Anda')

@section('content')
    <!-- Hero Section -->
    <main class="container mx-auto px-6 pt-12 pb-32 flex flex-col lg:flex-row items-center justify-between relative">
        <!-- Content -->
        <div class="lg:w-1/2 space-y-10 z-10">
            <div class="space-y-4">
                <h1 class="text-5xl lg:text-7xl font-bold leading-tight animate-fade-up">
                    Pesan Makanan <br>
                    <span class="text-emerald-500 drop-shadow-[0_0_15px_rgba(16,185,129,0.3)]">Favorit Anda</span>
                </h1>
                <p class="text-gray-400 text-lg lg:text-xl max-w-lg leading-relaxed animate-fade-up delay-1">
                    Nikmati hidangan lezat dengan sistem pemesanan online yang mudah dan cepat. Kami hadir untuk memberikan pengalaman kuliner terbaik bagi Anda.
                </p>
            </div>
            
            <div class="flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-6 pt-2 animate-fade-up delay-2">
                <a href="{{ route('menu.list') }}" class="btn-primary w-full sm:w-auto px-10 py-5 rounded-2xl font-bold flex items-center justify-center space-x-3 text-white">
                    <span>Pesan Sekarang</span>
                    <i data-lucide="arrow-right" class="w-5 h-5"></i>
                </a>
                <a href="{{ route('menu.list') }}" class="btn-secondary w-full sm:w-auto px-10 py-5 rounded-2xl font-bold glass text-white flex items-center justify-center">
                    Lihat Menu
                </a>
            </div>
        </div>

        <!-- Image -->
        <div class="lg:w-1/2 mt-20 lg:mt-0 relative flex justify-center items-center">
            <!-- Background Elements -->
            <div class="absolute w-[500px] h-[500px] bg-emerald-500/10 rounded-full blur-[120px] -z-10 animate-pulse"></div>
            
            <!-- Main Food Image -->
            <div class="relative z-10 floating">
                <div class="absolute -inset-4 bg-emerald-500/20 rounded-[60px] blur-2xl -z-10 opacity-50"></div>
                <img src="{{ asset('images/hero-food.png') }}" alt="Hidangan Lezat" class="w-[450px] lg:w-[550px] drop-shadow-[0_35px_60px_-15px_rgba(0,0,0,0.6)]">
                
                <!-- Floating Info Card -->
                <div class="absolute -bottom-10 -left-10 glass p-6 rounded-[32px] animate-fade-up delay-3 shadow-2xl">
                    <div class="flex items-center space-x-4">
                        <div class="bg-gradient-to-br from-orange-400 to-orange-600 p-4 rounded-2xl shadow-lg shadow-orange-500/20">
                            <i data-lucide="star" class="text-white fill-white w-6 h-6"></i>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-white leading-none">4.9</div>
                            <div class="text-xs text-gray-400 mt-1 uppercase tracking-wider font-semibold">Rating Pelanggan</div>
                        </div>
                    </div>
                </div>

                <!-- Floating Badge -->
                <div class="absolute -top-8 -right-8 glass px-6 py-4 rounded-2xl z-20 animate-bounce shadow-xl">
                    <div class="flex items-center space-x-3">
                        <span class="flex h-3 w-3 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500"></span>
                        </span>
                        <span class="text-sm font-bold">Hot Deal 🔥</span>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
