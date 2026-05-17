@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500 hover:shadow-md transition-shadow">
        <p class="text-sm text-gray-500 font-medium uppercase">Total Pendapatan</p>
        <p class="text-2xl font-bold text-gray-800 mt-2">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500 hover:shadow-md transition-shadow">
        <p class="text-sm text-gray-500 font-medium uppercase">Total Pesanan</p>
        <p class="text-2xl font-bold text-gray-800 mt-2">{{ $stats['total_transactions'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500 hover:shadow-md transition-shadow">
        <p class="text-sm text-gray-500 font-medium uppercase">Produk Baglog</p>
        <p class="text-2xl font-bold text-gray-800 mt-2">{{ $stats['total_products'] }}</p>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500 hover:shadow-md transition-shadow">
        <p class="text-sm text-gray-500 font-medium uppercase">Pengguna Terdaftar</p>
        <p class="text-2xl font-bold text-gray-800 mt-2">{{ $stats['total_users'] }}</p>
    </div>
</div>

<!-- Recent Transactions -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
        <h2 class="text-lg font-semibold text-gray-800">Transaksi Terbaru</h2>
        <a href="{{ route('transactions.index') }}" class="text-sm text-green-600 hover:text-green-800 font-medium">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm">
                    <th class="px-6 py-3 border-b font-medium">ID Pesanan</th>
                    <th class="px-6 py-3 border-b font-medium">Pelanggan</th>
                    <th class="px-6 py-3 border-b font-medium">Tanggal</th>
                    <th class="px-6 py-3 border-b font-medium">Total</th>
                    <th class="px-6 py-3 border-b font-medium">Status</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @forelse($recent_transactions as $trx)
                <tr class="hover:bg-gray-50 border-b border-gray-100">
                    <td class="px-6 py-4 font-medium text-gray-900">#TRX-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td class="px-6 py-4 text-gray-700">{{ $trx->user->name ?? 'User' }}</td>
                    <td class="px-6 py-4 text-gray-500">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                    <td class="px-6 py-4 text-gray-900 font-medium">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4">
                        @if($trx->status == 'completed')
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Selesai</span>
                        @elseif($trx->status == 'pending')
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Tertunda</span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">{{ ucfirst($trx->status) }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada transaksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
