<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu - Fina Berry</title>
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
        .input-field {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        .input-field:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
            outline: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -10px rgba(16, 185, 129, 0.5);
        }
    </style>
</head>
<body class="hero-gradient min-h-screen">
    <div class="container mx-auto px-6 py-12">
        <div class="max-w-3xl mx-auto">
            <!-- Header -->
            <div class="flex items-center justify-between mb-12">
                <div class="flex items-center space-x-4">
                    <img src="{{ asset('images/logo.jpg') }}" class="w-16 h-16 rounded-full border-2 border-emerald-500/30">
                    <div>
                        <h1 class="text-4xl font-bold mb-2">Tambah Menu</h1>
                        <p class="text-gray-400">Masukkan detail hidangan baru Anda</p>
                    </div>
                </div>
                <a href="{{ route('menu.index') }}" class="glass px-6 py-3 rounded-xl font-semibold text-sm flex items-center space-x-2 hover:bg-white/5 transition-all">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Batal</span>
                </a>
            </div>

            <!-- Form -->
            <div class="glass p-8 md:p-12 rounded-[40px]">
                <form action="{{ route('menu.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Nama Menu -->
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-400 uppercase tracking-wider">Nama Menu</label>
                            <input type="text" name="name" required placeholder="Contoh: Nasi Goreng Spesial" 
                                class="input-field w-full px-6 py-4 rounded-2xl text-white placeholder-gray-600">
                            @error('name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- Harga -->
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-400 uppercase tracking-wider">Harga (Rp)</label>
                            <input type="number" name="price" required placeholder="25000" 
                                class="input-field w-full px-6 py-4 rounded-2xl text-white placeholder-gray-600">
                            @error('price') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- Kategori -->
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-400 uppercase tracking-wider">Kategori</label>
                            <select name="category" class="input-field w-full px-6 py-4 rounded-2xl text-white appearance-none cursor-pointer">
                                <option value="Makanan">Makanan</option>
                                <option value="Minuman">Minuman</option>
                                <option value="Dessert">Dessert</option>
                                <option value="Snack">Snack</option>
                            </select>
                            @error('category') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <!-- Status Stok -->
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-400 uppercase tracking-wider">Status Stok</label>
                            <select name="is_available" class="input-field w-full px-6 py-4 rounded-2xl text-white appearance-none cursor-pointer">
                                <option value="1">Tersedia</option>
                                <option value="0">Habis</option>
                            </select>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-400 uppercase tracking-wider">Deskripsi (Opsional)</label>
                        <textarea name="description" rows="4" placeholder="Jelaskan detail menu ini..." 
                            class="input-field w-full px-6 py-4 rounded-2xl text-white placeholder-gray-600"></textarea>
                    </div>

                    <!-- Upload Foto -->
                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-400 uppercase tracking-wider">Foto Menu</label>
                        <div class="relative group">
                            <input type="file" name="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <div class="input-field w-full px-6 py-8 rounded-2xl border-dashed border-2 flex flex-col items-center justify-center text-gray-500 group-hover:border-emerald-500 group-hover:text-emerald-500 transition-all">
                                <i data-lucide="upload-cloud" class="w-10 h-10 mb-2"></i>
                                <span class="text-sm font-medium">Klik atau tarik foto ke sini</span>
                                <span class="text-[10px] mt-1 opacity-50">PNG, JPG, JPEG (Maks. 2MB)</span>
                            </div>
                        </div>
                        @error('image') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="btn-primary w-full py-5 rounded-2xl font-bold text-white shadow-lg text-lg">
                            Simpan Menu Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        // Image Preview Logic
        const imageInput = document.querySelector('input[name="image"]');
        const uploadZone = imageInput.nextElementSibling;
        const uploadIcon = uploadZone.querySelector('i');
        const uploadText = uploadZone.querySelector('span');

        imageInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                uploadText.innerText = file.name;
                uploadIcon.setAttribute('data-lucide', 'check-circle');
                uploadZone.classList.add('border-emerald-500', 'text-emerald-500');
                
                reader.onload = function(e) {
                    // Create preview if it doesn't exist
                    let preview = uploadZone.querySelector('img');
                    if (!preview) {
                        preview = document.createElement('img');
                        preview.className = 'w-32 h-32 object-cover rounded-xl mt-4 border-2 border-emerald-500/30';
                        uploadZone.appendChild(preview);
                    }
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(file);
                lucide.createIcons();
            }
        });
    </script>
</body>
</html>
