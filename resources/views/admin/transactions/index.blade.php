@extends('layouts.admin')
@section('title', 'Daftar Transaksi')

@section('content')
<div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
    <!-- Header of Card -->
    <div class="px-8 py-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
        <div class="flex flex-col">
            <h2 class="text-lg font-bold text-slate-800 tracking-tight">Semua Transaksi</h2>
            <span class="text-xs text-slate-400 mt-0.5">Pantau status pembayaran, verifikasi bukti transfer, dan proses pengiriman baglog</span>
        </div>
    </div>

    <!-- Table content -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-slate-400 text-xs uppercase tracking-wider bg-slate-50/20">
                    <th class="px-8 py-4 font-bold">ID Pesanan</th>
                    <th class="px-8 py-4 font-bold">Pelanggan</th>
                    <th class="px-8 py-4 font-bold">Tanggal Masuk</th>
                    <th class="px-8 py-4 font-bold">Total Harga</th>
                    <th class="px-8 py-4 font-bold">Status Pesanan</th>
                    <th class="px-8 py-4 font-bold w-36 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-700">
                @forelse($transactions as $trx)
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
                    <td class="px-8 py-4 text-right">
                        <a href="{{ route('transactions.show', $trx) }}" class="inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-50 hover:bg-slate-100 text-slate-600 hover:text-slate-800 border border-slate-200/60 transition-colors">
                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-8 py-16 text-center text-slate-400">
                        <div class="flex flex-col items-center justify-center space-y-3">
                            <svg class="w-14 h-14 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"></path>
                            </svg>
                            <p class="font-semibold text-slate-500">Belum Ada Transaksi Masuk</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Table Pagination Footer -->
    @if($transactions->hasPages())
    <div class="px-8 py-6 border-t border-slate-50 bg-slate-50/30">
        {{ $transactions->links() }}
    </div>
    @endif
</div>
@endsection
