@extends('layouts.admin')
@section('title', 'Daftar Transaksi')

@section('content')
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <h2 class="text-lg font-semibold text-gray-800">Semua Transaksi</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm">
                    <th class="px-6 py-3 border-b font-medium">ID Pesanan</th>
                    <th class="px-6 py-3 border-b font-medium">Pelanggan</th>
                    <th class="px-6 py-3 border-b font-medium">Tanggal</th>
                    <th class="px-6 py-3 border-b font-medium">Total Harga</th>
                    <th class="px-6 py-3 border-b font-medium">Status</th>
                    <th class="px-6 py-3 border-b font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @foreach($transactions as $trx)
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
                    <td class="px-6 py-4">
                        <a href="{{ route('transactions.show', $trx) }}" class="text-blue-600 hover:text-blue-800 font-medium">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $transactions->links() }}
    </div>
</div>
@endsection
