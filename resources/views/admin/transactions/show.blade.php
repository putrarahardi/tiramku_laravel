@extends('layouts.admin')
@section('title', 'Detail Transaksi')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Item Pesanan</h2>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-50 text-gray-600 text-sm">
                        <th class="px-4 py-2 border-b font-medium">Produk</th>
                        <th class="px-4 py-2 border-b font-medium text-center">Qty</th>
                        <th class="px-4 py-2 border-b font-medium text-right">Harga Satuan</th>
                        <th class="px-4 py-2 border-b font-medium text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @foreach($transaction->details as $detail)
                    <tr class="border-b border-gray-100">
                        <td class="px-4 py-3">{{ $detail->product->name ?? 'Produk Dihapus' }}</td>
                        <td class="px-4 py-3 text-center">{{ $detail->quantity }}</td>
                        <td class="px-4 py-3 text-right">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right font-medium">Rp {{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="flex justify-end mt-4">
                <div class="text-right">
                    <p class="text-sm text-gray-500">Total Harga</p>
                    <p class="text-xl font-bold text-gray-900">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Pelanggan</h2>
            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-gray-500">Nama Lengkap</p>
                    <p class="font-medium text-gray-900">{{ $transaction->user->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Email</p>
                    <p class="font-medium text-gray-900">{{ $transaction->user->email ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Tanggal Transaksi</p>
                    <p class="font-medium text-gray-900">{{ $transaction->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Update Status</h2>
            <form action="{{ route('transactions.update', $transaction) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Saat Ini</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-green-500">
                        <option value="pending" {{ $transaction->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $transaction->status == 'processing' ? 'selected' : '' }}>Diproses</option>
                        <option value="completed" {{ $transaction->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ $transaction->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</div>
@endsection
