<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - Fina Berry</title>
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
                    <h1 class="text-4xl font-bold mb-2">Manajemen User</h1>
                    <p class="text-gray-400">Kelola hak akses untuk Admin, Kasir, dan Pelanggan</p>
                </div>
            </div>
            <a href="{{ route('dashboard') }}" class="glass px-6 py-3 rounded-xl font-semibold text-sm flex items-center space-x-2 hover:bg-white/5 transition-all">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali</span>
            </a>
        </div>

        <div class="glass rounded-[32px] overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="p-6 text-xs uppercase tracking-widest text-gray-500 font-bold">Nama</th>
                        <th class="p-6 text-xs uppercase tracking-widest text-gray-500 font-bold">Email</th>
                        <th class="p-6 text-xs uppercase tracking-widest text-gray-500 font-bold">Role</th>
                        <th class="p-6 text-xs uppercase tracking-widest text-gray-500 font-bold">Terdaftar Pada</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr class="border-t border-white/5 hover:bg-white/5 transition-all">
                            <td class="p-6">
                                <div class="flex items-center space-x-4">
                                    <img src="https://ui-avatars.com/api/?name={{ $user->name }}&background=random" class="w-10 h-10 rounded-xl">
                                    <span class="font-bold text-white">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="p-6 text-gray-400">{{ $user->email }}</td>
                            <td class="p-6">
                                @if($user->role == 'admin')
                                    <span class="px-3 py-1 rounded-full bg-red-500/10 text-red-500 text-[10px] font-bold uppercase tracking-wider border border-red-500/20">Admin</span>
                                @elseif($user->role == 'kasir')
                                    <span class="px-3 py-1 rounded-full bg-blue-500/10 text-blue-500 text-[10px] font-bold uppercase tracking-wider border border-blue-500/20">Kasir</span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-500 text-[10px] font-bold uppercase tracking-wider border border-emerald-500/20">User</span>
                                @endif
                            </td>
                            <td class="p-6 text-sm text-gray-500">{{ $user->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
