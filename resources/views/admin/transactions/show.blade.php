@extends('layouts.admin')
@section('title', 'Detail Transaksi')

@section('content')
<!-- Back Button -->
<div class="mb-6">
    <a href="{{ route('transactions.index') }}" class="inline-flex items-center space-x-2 text-sm font-semibold text-slate-500 hover:text-slate-800 transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        <span>Kembali ke Daftar Transaksi</span>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
    <!-- Left Column: Order Items -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-[2rem] border border-slate-100 p-8 shadow-sm">
            <div class="flex items-center justify-between border-b border-slate-100 pb-5 mb-6">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-800 tracking-tight">Item Pesanan</h2>
                        <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider mt-0.5">Detail Baglog yang Dipesan</p>
                    </div>
                </div>
                <span class="text-xs font-bold text-slate-400">Order ID: #TRX-{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</span>
            </div>

            <!-- Items Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 text-xs uppercase tracking-wider bg-slate-50/20">
                            <th class="px-4 py-3 font-bold">Produk</th>
                            <th class="px-4 py-3 font-bold text-center">Jumlah (Qty)</th>
                            <th class="px-4 py-3 font-bold text-right">Harga Satuan</th>
                            <th class="px-4 py-3 font-bold text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-slate-700">
                        @foreach($transaction->details as $detail)
                        <tr class="border-b border-slate-50 hover:bg-slate-50/30 transition-colors">
                            <td class="px-4 py-4 font-bold text-slate-900 leading-tight">
                                {{ $detail->product->name ?? 'Produk Dihapus' }}
                                <span class="block text-[10px] text-slate-400 font-medium tracking-wide mt-1 uppercase">ID: #PROD-{{ str_pad($detail->product_id ?? 0, 4, '0', STR_PAD_LEFT) }}</span>
                            </td>
                            <td class="px-4 py-4 text-center font-bold text-slate-800">{{ $detail->quantity }} paket</td>
                            <td class="px-4 py-4 text-right text-slate-500 font-medium">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                            <td class="px-4 py-4 text-right font-extrabold text-slate-900">Rp {{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Total Price Section -->
            <div class="flex justify-end mt-8 pt-6 border-t border-slate-100">
                <div class="text-right bg-slate-50/60 p-5 rounded-2xl border border-slate-100 w-full sm:w-80">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Pembayaran</p>
                    <p class="text-2xl font-black text-emerald-600 tracking-tight mt-1.5">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Details & Update -->
    <div class="space-y-6">
        <!-- Customer Info Card -->
        <div class="bg-white rounded-[2rem] border border-slate-100 p-6 shadow-sm">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 pb-3 border-b border-slate-50 flex items-center">
                <svg class="w-4 h-4 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                Informasi Pelanggan
            </h3>
            <div class="space-y-4 text-sm">
                <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap</span>
                    <span class="font-bold text-slate-800 block mt-0.5">{{ $transaction->user->name ?? '-' }}</span>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alamat Email</span>
                    <span class="font-semibold text-slate-600 block mt-0.5">{{ $transaction->user->email ?? '-' }}</span>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal Transaksi</span>
                    <span class="font-semibold text-slate-500 block mt-0.5">{{ $transaction->created_at->format('d M Y, H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- Shipping Info Card -->
        <div class="bg-white rounded-[2rem] border border-slate-100 p-6 shadow-sm">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 pb-3 border-b border-slate-50 flex items-center">
                <svg class="w-4 h-4 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Informasi Pengiriman
            </h3>
            <div class="space-y-4 text-sm">
                <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nomor Handphone</span>
                    <span class="font-bold text-slate-800 block mt-0.5">{{ $transaction->phone_number ?? '-' }}</span>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alamat Lengkap</span>
                    <span class="font-medium text-slate-600 block mt-0.5 leading-relaxed">{{ $transaction->address ?? '-' }}</span>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kota & Provinsi</span>
                        <span class="font-semibold text-slate-700 block mt-0.5">{{ $transaction->city ?? '-' }}, {{ $transaction->province ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kode Pos</span>
                        <span class="font-bold text-slate-800 block mt-0.5">{{ $transaction->postal_code ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Info Card -->
        <div class="bg-white rounded-[2rem] border border-slate-100 p-6 shadow-sm">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 pb-3 border-b border-slate-50 flex items-center">
                <svg class="w-4 h-4 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                </svg>
                Bukti Transfer & Pembayaran
            </h3>
            @if($transaction->payment)
                <div class="space-y-4 text-sm">
                    <div>
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Metode Pembayaran</span>
                        <span class="font-bold text-slate-800 block mt-0.5">{{ $transaction->payment->payment_method }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status Pembayaran</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200 mt-1 uppercase">
                            {{ $transaction->payment->status }}
                        </span>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Foto Bukti Transfer</span>
                        <div class="relative group rounded-2xl overflow-hidden shadow-sm border border-slate-200 bg-slate-50 flex items-center justify-center">
                            <a href="{{ asset('storage/' . $transaction->payment->proof_image) }}" target="_blank" class="block w-full">
                                <img src="{{ asset('storage/' . $transaction->payment->proof_image) }}" alt="Bukti Pembayaran" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                    <span class="text-white text-xs font-bold bg-white/20 backdrop-blur-md px-3.5 py-2 rounded-xl border border-white/30">
                                        Perbesar Gambar
                                    </span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-6 bg-slate-50 rounded-2xl border border-dashed border-slate-200">
                    <p class="text-xs text-slate-400 font-medium italic">Belum ada bukti pembayaran yang diunggah.</p>
                </div>
            @endif
        </div>

        <!-- Status Change Form Card -->
        <div class="bg-white rounded-[2rem] border border-slate-100 p-6 shadow-sm">
            <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 pb-3 border-b border-slate-50 flex items-center">
                <svg class="w-4 h-4 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Perbarui Status Pesanan
            </h3>
            
            <form action="{{ route('transactions.update', $transaction) }}" method="POST">
                @csrf @method('PUT')
                
                <div class="mb-5">
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Pilih Status Baru</label>
                    <select name="status" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3.5 text-sm text-slate-800 font-bold focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-200">
                        <option value="pending" {{ $transaction->status == 'pending' ? 'selected' : '' }}>Pending (Tertunda)</option>
                        <option value="waiting_verification" {{ $transaction->status == 'waiting_verification' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                        <option value="processing" {{ $transaction->status == 'processing' ? 'selected' : '' }}>Diproses (Produksi Baglog)</option>
                        <option value="completed" {{ $transaction->status == 'completed' ? 'selected' : '' }}>Selesai (Diterima)</option>
                        <option value="cancelled" {{ $transaction->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <button type="submit" class="w-full bg-emerald-600 text-white rounded-2xl py-3.5 font-semibold hover:bg-emerald-700 transition-all duration-300 shadow-lg shadow-emerald-600/15 hover:shadow-xl hover:shadow-emerald-600/25 transform hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98] flex items-center justify-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
