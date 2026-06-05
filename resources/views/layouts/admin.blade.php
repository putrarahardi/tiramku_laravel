<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Tiramku')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="bg-[#f8fafc] text-slate-800 flex h-screen overflow-hidden">
    <!-- Sidebar -->
    <aside class="w-64 bg-slate-950 text-slate-300 flex flex-col hidden md:flex border-r border-slate-900 shadow-xl z-20">
        <!-- Sidebar Brand Header -->
        <div class="h-20 flex items-center px-6 border-b border-slate-900 bg-slate-950/60 backdrop-blur-sm">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 group">
                <div class="w-9 h-9 rounded-xl bg-emerald-500 flex items-center justify-center text-white shadow-lg shadow-emerald-500/20 transform group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                </div>
                <div class="flex flex-col">
                    <span class="text-lg font-bold tracking-tight text-white leading-none">Tiramku</span>
                    <span class="text-[10px] text-emerald-400 uppercase tracking-widest font-semibold mt-1">Admin Panel</span>
                </div>
            </a>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-1.5 overflow-y-auto">
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-600/10 text-emerald-400 font-semibold shadow-inner' : 'hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('admin.dashboard') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"></path>
                </svg>
                Dashboard
            </a>

            <!-- Katalog Produk -->
            <a href="{{ route('products.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('products.*') ? 'bg-emerald-600/10 text-emerald-400 font-semibold shadow-inner' : 'hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('products.*') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                Katalog Produk
            </a>

            <!-- Transaksi -->
            <a href="{{ route('transactions.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('transactions.*') ? 'bg-emerald-600/10 text-emerald-400 font-semibold shadow-inner' : 'hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('transactions.*') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
                Riwayat Transaksi
            </a>

            <!-- Aturan Pakar -->
            <a href="{{ route('rules.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('rules.*') ? 'bg-emerald-600/10 text-emerald-400 font-semibold shadow-inner' : 'hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('rules.*') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                </svg>
                Aturan Pakar
            </a>

            <!-- Edukasi Tanam -->
            <a href="{{ route('articles.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('articles.*') ? 'bg-emerald-600/10 text-emerald-400 font-semibold shadow-inner' : 'hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('articles.*') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                Edukasi Tanam
            </a>

            <!-- Banner Header -->
            <a href="{{ route('banners.index') }}" class="flex items-center px-4 py-3 rounded-xl transition-all duration-200 group {{ request()->routeIs('banners.*') ? 'bg-emerald-600/10 text-emerald-400 font-semibold shadow-inner' : 'hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 mr-3 transition-colors {{ request()->routeIs('banners.*') ? 'text-emerald-400' : 'text-slate-400 group-hover:text-emerald-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                Banner Header
            </a>
        </nav>

        <!-- Sidebar Footer & Logout -->
        <div class="p-4 border-t border-slate-900 bg-slate-950/40">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center space-x-2 bg-slate-900 hover:bg-red-950 hover:text-red-400 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 border border-slate-800 hover:border-red-900/50">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Panel -->
    <main class="flex-1 flex flex-col overflow-hidden">
        <!-- Main Top Header -->
        <header class="h-20 bg-white/70 backdrop-blur-md border-b border-slate-100 flex items-center justify-between px-8 z-10">
            <div class="flex flex-col">
                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Halaman Admin</span>
                <h1 class="text-xl font-bold text-slate-800 tracking-tight mt-0.5">@yield('title', 'Overview')</h1>
            </div>
            
            <div class="flex items-center space-x-6">
                <!-- User Profile Container -->
                <div class="flex items-center space-x-3 bg-slate-50 border border-slate-100 py-1.5 pl-3 pr-4 rounded-2xl shadow-sm">
                    <div class="w-9 h-9 rounded-xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-600 font-bold text-sm relative">
                        A
                        <div class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-emerald-500 border-2 border-white ring-1 ring-emerald-300"></div>
                    </div>
                    <div class="flex flex-col text-left">
                        <span class="text-sm font-semibold text-slate-700 leading-tight">Administrator</span>
                        <span class="text-[10px] text-slate-400 font-medium leading-tight">Utama / Owner</span>
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic Content Body Container -->
        <div class="flex-1 overflow-y-auto p-8">
            <!-- Toast-like Success Notification Banner -->
            @if(session('success'))
                <div class="max-w-4xl mx-auto bg-emerald-50/80 backdrop-blur-sm border border-emerald-200/60 shadow-lg shadow-emerald-500/5 text-emerald-800 px-5 py-4 rounded-2xl mb-6 flex items-start space-x-3 transform animate-fade-in transition-all duration-300" role="alert">
                    <div class="w-6 h-6 rounded-full bg-emerald-500/20 flex items-center justify-center text-emerald-600 flex-shrink-0 mt-0.5">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <span class="text-sm font-semibold leading-relaxed">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <!-- Page Specific Views -->
            <div class="max-w-7xl mx-auto">
                @yield('content')
            </div>
        </div>
    </main>
</body>
</html>
