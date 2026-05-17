<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Tiramku')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 flex h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-green-800 text-white flex flex-col hidden md:flex">
        <div class="h-16 flex items-center px-6 border-b border-green-700">
            <span class="text-2xl font-bold tracking-wider">🌱 Tiramku</span>
        </div>
        <nav class="flex-1 px-4 py-6 space-y-2">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('admin.dashboard') ? 'bg-green-700' : 'hover:bg-green-700' }} rounded-lg transition-colors">
                Dashboard
            </a>
            <a href="{{ route('products.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('products.*') ? 'bg-green-700' : 'hover:bg-green-700' }} rounded-lg transition-colors">
                Katalog Produk
            </a>
            <a href="{{ route('transactions.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('transactions.*') ? 'bg-green-700' : 'hover:bg-green-700' }} rounded-lg transition-colors">
                Transaksi
            </a>
            <a href="{{ route('rules.index') }}" class="flex items-center px-4 py-3 {{ request()->routeIs('rules.*') ? 'bg-green-700' : 'hover:bg-green-700' }} rounded-lg transition-colors">
                Aturan Pakar
            </a>
        </nav>
        <div class="p-4 border-t border-green-700">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-green-900 hover:bg-green-600 px-4 py-2 rounded text-sm transition-colors text-white font-medium text-center">Logout</button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col overflow-hidden">
        <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6 z-10">
            <h1 class="text-xl font-semibold text-gray-800">@yield('title', 'Overview')</h1>
            <div class="flex items-center space-x-4">
                <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center text-white font-bold">A</div>
                <span class="text-gray-700 font-medium">Administrator</span>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-6">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @yield('content')
        </div>
    </main>
</body>
</html>
