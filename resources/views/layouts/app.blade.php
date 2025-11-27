<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="flex antialiased selection:bg-purple-500 selection:text-white">

    <aside class="w-64 h-screen fixed glass-sidebar flex flex-col justify-between transition-all duration-300 z-50">
        <div>
            <div class="p-6 flex items-center gap-3 border-b border-white/10">
                <div class="w-8 h-8 bg-purple-600 rounded-lg flex items-center justify-center shadow-lg shadow-purple-500/30">
                    <i class="fas fa-cash-register text-white text-sm"></i>
                </div>
                <h1 class="text-xl font-bold tracking-wide bg-clip-text text-transparent bg-gradient-to-r from-purple-400 to-pink-600">
                    WizzyPOS
                </h1>
            </div>

            <nav class="mt-6 px-4 space-y-2">
                <a href="{{ route('dashboard') }}" 
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('dashboard') ? 'bg-purple-600 text-white shadow-lg shadow-purple-500/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fas fa-home w-5"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                
                <a href="{{ route('kasir.index') }}" 
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('kasir.index') ? 'bg-purple-600 text-white shadow-lg shadow-purple-500/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fas fa-calculator w-5"></i>
                    <span class="font-medium">Kasir</span>
                </a>

                <a href="{{ route('produk.index') }}" 
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('produk.index') ? 'bg-purple-600 text-white shadow-lg shadow-purple-500/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fas fa-box w-5"></i>
                    <span class="font-medium">Stok Produk</span>
                </a>

                <a href="{{ route('pelanggan.index') }}" 
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('pelanggan.index') ? 'bg-purple-600 text-white shadow-lg shadow-purple-500/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fas fa-users w-5"></i>
                    <span class="font-medium">Pelanggan</span>
                </a>

                <a href="{{ route('riwayat.index') }}" 
                class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('riwayat.index') ? 'bg-purple-600 text-white shadow-lg shadow-purple-500/20' : 'text-gray-400 hover:bg-white/5 hover:text-white' }}">
                    <i class="fas fa-history w-5"></i>
                    <span class="font-medium">Riwayat</span>
                </a>
            </nav>
        </div>
        
        <div class="p-4 border-t border-white/10">
            <div class="glass p-3 rounded-xl flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-purple-500"></div>
                <div>
                    <p class="text-sm font-bold text-white">Andy</p>
                    <p class="text-xs text-gray-400">XII RPL 1 Student</p>
                </div>
            </div>
        </div>
    </aside>

    <main class="ml-64 flex-1 p-8 h-screen overflow-y-auto">
        @yield('content')
        
        <footer class="mt-12 py-6 border-t border-white/5 text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} KasirPro POS System. Built with Laravel & Glassmorphism.
        </footer>
    </main>

</body>
</html>