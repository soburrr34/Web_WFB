@extends('layouts.app')

@section('title', 'Menu Kami - Fina Berry')

@section('styles')
    <style>
        .menu-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .menu-card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: rgba(16, 185, 129, 0.3);
        }
        .category-btn {
            transition: all 0.3s ease;
        }
        .category-btn.active {
            background: #10b981;
            color: white;
            box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.4);
        }
        .cart-badge {
            animation: bounce 0.5s ease;
        }
        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.2); }
        }
    </style>
@endsection

@section('content')
    <main class="container mx-auto px-6 py-12">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-12 gap-8">
            <div>
                <h1 class="text-5xl font-bold mb-4">Menu <span class="text-emerald-500">Terbaik</span></h1>
                <p class="text-gray-400 max-w-md">Pilih hidangan favorit Anda dan kami akan mengantarkannya langsung ke meja Anda.</p>
            </div>
            
            <div class="flex items-center space-x-3 overflow-x-auto pb-2 scrollbar-hide">
                <button onclick="filterCategory('Semua')" class="category-btn active px-6 py-3 rounded-full glass text-sm font-bold whitespace-nowrap">Semua</button>
                <button onclick="filterCategory('Makanan')" class="category-btn px-6 py-3 rounded-full glass text-sm font-bold text-gray-400 whitespace-nowrap text-gray-400">Makanan</button>
                <button onclick="filterCategory('Minuman')" class="category-btn px-6 py-3 rounded-full glass text-sm font-bold text-gray-400 whitespace-nowrap text-gray-400">Minuman</button>
                <button onclick="filterCategory('Dessert')" class="category-btn px-6 py-3 rounded-full glass text-sm font-bold text-gray-400 whitespace-nowrap text-gray-400">Dessert</button>
            </div>
        </div>

        <!-- Grid Menu -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach($menus as $menu)
                <div class="menu-card glass rounded-[32px] overflow-hidden flex flex-col h-full group" data-category="{{ $menu->category }}">
                    <!-- Image -->
                    <div class="relative h-56 overflow-hidden">
                        @if($menu->image)
                            <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        @else
                            <div class="w-full h-full bg-white/5 flex items-center justify-center">
                                <i data-lucide="utensils" class="text-gray-600 w-12 h-12"></i>
                            </div>
                        @endif
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1 rounded-full glass text-[10px] font-bold uppercase tracking-wider text-emerald-400 border-emerald-500/30">
                                {{ $menu->category }}
                            </span>
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="p-6 flex flex-col flex-1">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold group-hover:text-emerald-400 transition-colors">{{ $menu->name }}</h3>
                        </div>
                        <p class="text-gray-400 text-sm mb-6 flex-1 line-clamp-2">{{ $menu->description }}</p>
                        
                        <div class="flex items-center justify-between mt-auto">
                            <div>
                                <span class="text-xs text-gray-500 block uppercase font-bold tracking-widest">Harga</span>
                                <span class="text-xl font-bold">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                            </div>
                            
                            @if($menu->is_available)
                                <button type="button" 
                                    class="add-to-cart-btn p-4 rounded-2xl bg-emerald-500 hover:bg-emerald-600 text-white transition-all shadow-lg shadow-emerald-500/20 active:scale-90"
                                    data-menu="{{ json_encode($menu) }}">
                                    <i data-lucide="plus" class="w-5 h-5 pointer-events-none"></i>
                                </button>
                            @else
                                <span class="px-4 py-2 rounded-xl bg-red-500/10 text-red-500 text-xs font-bold uppercase tracking-wider">Habis</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <!-- Side Cart -->
    <div id="side-cart" class="fixed inset-y-0 right-0 w-full max-w-md bg-[#1e1435] shadow-2xl z-[100] transform translate-x-full transition-transform duration-500 flex flex-col border-l border-white/5">
        <div class="p-8 border-b border-white/5 flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <div class="bg-emerald-500/20 p-3 rounded-2xl">
                    <i data-lucide="shopping-bag" class="text-emerald-500 w-6 h-6"></i>
                </div>
                <div>
                    <h2 class="text-2xl font-bold text-white">Pesanan Anda</h2>
                    <p class="text-xs text-gray-400 uppercase tracking-widest font-bold mt-1">Meja {{ session('table_number', '-') }}</p>
                </div>
            </div>
            <button onclick="toggleCart()" class="text-gray-400 hover:text-white transition-colors">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>

        <div id="cart-items" class="flex-1 overflow-y-auto p-8 space-y-6">
            <div class="flex flex-col items-center justify-center h-full text-center text-gray-500">
                <i data-lucide="shopping-cart" class="w-16 h-16 mb-4 opacity-10"></i>
                <p>Keranjang Anda masih kosong.</p>
                <button onclick="toggleCart()" class="text-emerald-500 mt-4 font-bold hover:underline">Mulai Belanja</button>
            </div>
        </div>

        <div class="p-8 glass m-6 rounded-[32px] space-y-6">
            <div class="flex items-center justify-between">
                <span class="text-gray-400 font-medium">Total Pembayaran</span>
                <span id="cart-total" class="text-2xl font-bold text-white">Rp 0</span>
            </div>
            
            <form action="{{ route('pemesanan.store') }}" method="POST" id="order-form">
                @csrf
                <div id="hidden-inputs"></div>
                <button type="submit" id="btn-checkout" disabled class="w-full py-5 rounded-2xl bg-emerald-500 disabled:opacity-50 disabled:cursor-not-allowed font-bold text-white shadow-lg shadow-emerald-500/20 transition-all hover:scale-[1.02]">
                    Kirim Pesanan Sekarang
                </button>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        let cart = [];

        // Override the navbar cart button to toggle our side-cart
        const mainCartBtn = document.querySelector('a[href="{{ route('menu.list') }}"][class*="relative"]');
        if (mainCartBtn) {
            mainCartBtn.addEventListener('click', (e) => {
                e.preventDefault();
                toggleCart();
            });
        }

        function toggleCart() {
            const cartPanel = document.getElementById('side-cart');
            if (cartPanel) cartPanel.classList.toggle('translate-x-full');
        }

        // Handle Add to Cart Click
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.add-to-cart-btn');
            if (btn) {
                try {
                    const menu = JSON.parse(btn.dataset.menu);
                    addToCart(menu);
                } catch (err) {
                    console.error('Failed to parse menu data:', err);
                }
            }
        });

        function addToCart(menu) {
            console.log('Adding to cart:', menu);
            const existing = cart.find(item => item.id === menu.id);
            if (existing) {
                existing.quantity++;
            } else {
                cart.push({ ...menu, quantity: 1 });
            }
            updateCart();
            
            // Visual feedback on navbar cart
            const cartBtn = document.querySelector('a[href="{{ route('menu.list') }}"][class*="relative"]');
            if (cartBtn) {
                cartBtn.classList.add('cart-badge');
                setTimeout(() => cartBtn.classList.remove('cart-badge'), 500);
            }

            // Open cart automatically on first item
            if (cart.length === 1) {
                const cartPanel = document.getElementById('side-cart');
                if (cartPanel && cartPanel.classList.contains('translate-x-full')) {
                    toggleCart();
                }
            }
        }

        function updateCart() {
            const cartItems = document.getElementById('cart-items');
            const cartTotal = document.getElementById('cart-total');
            const btnCheckout = document.getElementById('btn-checkout');
            const hiddenInputs = document.getElementById('hidden-inputs');

            if (cart.length === 0) {
                cartItems.innerHTML = `<div class="flex flex-col items-center justify-center h-full text-center text-gray-500">
                    <i data-lucide="shopping-cart" class="w-16 h-16 mb-4 opacity-10"></i>
                    <p>Keranjang Anda masih kosong.</p>
                </div>`;
                lucide.createIcons();
                cartTotal.innerText = 'Rp 0';
                btnCheckout.disabled = true;
                hiddenInputs.innerHTML = '';
                return;
            }

            let html = '';
            let total = 0;
            let inputs = '';

            cart.forEach((item, index) => {
                const subtotal = item.price * item.quantity;
                total += subtotal;
                
                html += `
                    <div class="flex items-center space-x-4 bg-white/5 p-4 rounded-2xl">
                        <img src="${item.image ? '/storage/' + item.image : ''}" class="w-16 h-16 rounded-xl object-cover">
                        <div class="flex-1">
                            <h4 class="font-bold text-sm text-white">${item.name}</h4>
                            <div class="flex items-center justify-between mt-2">
                                <div class="flex items-center space-x-3 text-white">
                                    <button onclick="changeQty(${index}, -1)" class="w-6 h-6 rounded-full bg-white/10 flex items-center justify-center text-xs hover:bg-emerald-500 transition-colors">-</button>
                                    <span class="text-sm font-bold">${item.quantity}</span>
                                    <button onclick="changeQty(${index}, 1)" class="w-6 h-6 rounded-full bg-white/10 flex items-center justify-center text-xs hover:bg-emerald-500 transition-colors">+</button>
                                </div>
                                <span class="text-sm font-bold text-emerald-400">Rp ${(subtotal).toLocaleString('id-ID')}</span>
                            </div>
                        </div>
                    </div>
                `;

                inputs += `<input type="hidden" name="items[${index}][menu_id]" value="${item.id}">`;
                inputs += `<input type="hidden" name="items[${index}][quantity]" value="${item.quantity}">`;
            });

            cartItems.innerHTML = html;
            cartTotal.innerText = 'Rp ' + total.toLocaleString('id-ID');
            btnCheckout.disabled = false;
            hiddenInputs.innerHTML = inputs;
        }

        function changeQty(index, delta) {
            cart[index].quantity += delta;
            if (cart[index].quantity <= 0) {
                cart.splice(index, 1);
            }
            updateCart();
        }

        function filterCategory(cat) {
            const btns = document.querySelectorAll('.category-btn');
            btns.forEach(b => b.classList.remove('active'));
            btns.forEach(b => {
                if (b.innerText === cat) {
                    b.classList.add('active');
                }
            });

            const cards = document.querySelectorAll('.menu-card');
            cards.forEach(c => {
                if (cat === 'Semua' || c.dataset.category === cat) {
                    c.style.display = 'flex';
                } else {
                    c.style.display = 'none';
                }
            });
        }
    </script>
@endsection
