@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <!-- Total Pendapatan Card -->
    <div class="bg-white rounded-[2rem] border border-slate-100 p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
        <div class="flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Pendapatan</span>
                <span class="text-2xl font-extrabold text-slate-800 tracking-tight mt-2 leading-none">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-500 text-white flex items-center justify-center shadow-lg shadow-emerald-500/20 group-hover:scale-105 transition-transform duration-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
        <div class="mt-4 flex items-center text-xs text-emerald-600 font-semibold bg-emerald-50/50 py-1 px-2.5 rounded-lg w-max">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
            Akumulasi Transaksi Sukses
        </div>
    </div>

    <!-- Total Pesanan Card -->
    <div class="bg-white rounded-[2rem] border border-slate-100 p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
        <div class="flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Pesanan</span>
                <span class="text-2xl font-extrabold text-slate-800 tracking-tight mt-2 leading-none">{{ $stats['total_transactions'] }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-500 text-white flex items-center justify-center shadow-lg shadow-emerald-500/20 group-hover:scale-105 transition-transform duration-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
            </div>
        </div>
        <div class="mt-4 flex items-center text-xs text-emerald-600 font-semibold bg-emerald-50/50 py-1 px-2.5 rounded-lg w-max">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
            Semua Riwayat Pemesanan
        </div>
    </div>

    <!-- Produk Baglog Card -->
    <div class="bg-white rounded-[2rem] border border-slate-100 p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
        <div class="flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Produk Baglog</span>
                <span class="text-2xl font-extrabold text-slate-800 tracking-tight mt-2 leading-none">{{ $stats['total_products'] }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-500 text-white flex items-center justify-center shadow-lg shadow-emerald-500/20 group-hover:scale-105 transition-transform duration-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                </svg>
            </div>
        </div>
        <div class="mt-4 flex items-center text-xs text-emerald-600 font-semibold bg-emerald-50/50 py-1 px-2.5 rounded-lg w-max">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
            Varian Baglog Terdaftar
        </div>
    </div>

    <!-- Pengguna Terdaftar Card -->
    <div class="bg-white rounded-[2rem] border border-slate-100 p-6 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 group">
        <div class="flex items-center justify-between">
            <div class="flex flex-col">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pengguna Terdaftar</span>
                <span class="text-2xl font-extrabold text-slate-800 tracking-tight mt-2 leading-none">{{ $stats['total_users'] }}</span>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-500 text-white flex items-center justify-center shadow-lg shadow-emerald-500/20 group-hover:scale-105 transition-transform duration-300">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                </svg>
            </div>
        </div>
        <div class="mt-4 flex items-center text-xs text-emerald-600 font-semibold bg-emerald-50/50 py-1 px-2.5 rounded-lg w-max">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
            Anggota Petani Tiramku
        </div>
    </div>
</div>

<!-- Recent Transactions Section -->
<div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
    <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
        <div class="flex flex-col">
            <h2 class="text-lg font-bold text-slate-800 tracking-tight">Transaksi Terbaru</h2>
            <span class="text-xs text-slate-400 mt-0.5">Daftar pesanan baglog masuk terakhir</span>
        </div>
        <a href="{{ route('transactions.index') }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700 bg-emerald-50 hover:bg-emerald-100/80 px-4 py-2 rounded-xl transition-all duration-200 flex items-center">
            <span>Lihat Semua</span>
            <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-slate-400 text-xs uppercase tracking-wider bg-slate-50/20">
                    <th class="px-8 py-4 font-bold">ID Pesanan</th>
                    <th class="px-8 py-4 font-bold">Pelanggan</th>
                    <th class="px-8 py-4 font-bold">Tanggal Masuk</th>
                    <th class="px-8 py-4 font-bold">Total Harga</th>
                    <th class="px-8 py-4 font-bold">Status Pesanan</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-700">
                @forelse($recent_transactions as $trx)
                <tr class="hover:bg-slate-50/80 border-b border-slate-50 transition-colors">
                    <td class="px-8 py-4 font-bold text-slate-900">#TRX-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td class="px-8 py-4 font-medium">{{ $trx->user->name ?? 'User' }}</td>
                    <td class="px-8 py-4 text-slate-400 font-medium">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                    <td class="px-8 py-4 text-slate-900 font-bold">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                    <td class="px-8 py-4">
                        @if($trx->status == 'completed')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                Selesai
                            </span>
                        @elseif($trx->status == 'pending')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5 animate-pulse"></span>
                                Tertunda
                            </span>
                        @elseif($trx->status == 'processing')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-sky-500 mr-1.5 animate-pulse"></span>
                                Diproses
                            </span>
                        @elseif($trx->status == 'waiting_verification')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 mr-1.5 animate-pulse"></span>
                                Menunggu Verifikasi
                            </span>
                        @elseif($trx->status == 'cancelled')
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500 mr-1.5"></span>
                                Dibatalkan
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-50 text-slate-700 border border-slate-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400 mr-1.5"></span>
                                {{ ucfirst($trx->status) }}
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-16 text-center text-slate-400">
                        <div class="flex flex-col items-center justify-center space-y-3">
                            <svg class="w-14 h-14 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <p class="font-semibold text-slate-500">Belum Ada Transaksi Masuk</p>
                            <p class="text-xs text-slate-400">Transaksi baru dari aplikasi Flutter akan muncul di sini secara langsung.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
