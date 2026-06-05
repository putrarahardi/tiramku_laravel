@extends('layouts.admin')
@section('title', 'Katalog Produk Baglog')

@section('content')
<div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
    <!-- Header of Card -->
    <div class="px-8 py-6 border-b border-slate-50 flex flex-col sm:flex-row sm:justify-between sm:items-center bg-slate-50/50 gap-4">
        <div class="flex flex-col">
            <h2 class="text-lg font-bold text-slate-800 tracking-tight">Daftar Produk</h2>
            <span class="text-xs text-slate-400 mt-0.5">Kelola seluruh jenis baglog jamur tiram dan produk terkait</span>
        </div>
        <a href="{{ route('products.create') }}" class="inline-flex items-center justify-center space-x-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 shadow-lg shadow-emerald-600/15 hover:shadow-xl hover:shadow-emerald-600/25 transform hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Tambah Produk</span>
        </a>
    </div>

    <!-- Product Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-slate-400 text-xs uppercase tracking-wider bg-slate-50/20">
                    <th class="px-8 py-4 font-bold w-24">Foto</th>
                    <th class="px-8 py-4 font-bold">Nama Produk</th>
                    <th class="px-8 py-4 font-bold">Kategori</th>
                    <th class="px-8 py-4 font-bold">Harga Satuan</th>
                    <th class="px-8 py-4 font-bold">Spesifikasi</th>
                    <th class="px-8 py-4 font-bold text-center">Stok</th>
                    <th class="px-8 py-4 font-bold w-40 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-700">
                @forelse($products as $product)
                <tr class="hover:bg-slate-50/80 border-b border-slate-50 transition-colors">
                    <td class="px-8 py-4">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="h-14 w-14 object-cover rounded-2xl shadow-sm border border-slate-100 bg-slate-50">
                        @else
                            <div class="h-14 w-14 bg-emerald-50 text-emerald-600 rounded-2xl border border-emerald-100 flex items-center justify-center shadow-inner">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                        @endif
                    </td>
                    <td class="px-8 py-4 font-bold text-slate-900 leading-tight">
                        {{ $product->name }}
                        <span class="block text-[10px] text-slate-400 font-medium tracking-wide mt-1 uppercase">ID: #PROD-{{ str_pad($product->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </td>
                    <td class="px-8 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                            {{ $product->category->name ?? 'Mushroom' }}
                        </span>
                    </td>
                    <td class="px-8 py-4 text-slate-900 font-bold">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </td>
                    <td class="px-8 py-4 font-medium text-slate-500">
                        {{ $product->paket }} baglog <span class="text-xs text-slate-400">/paket</span>
                    </td>
                    <td class="px-8 py-4 text-center">
                        @if($product->stock > 50)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                {{ $product->stock }} baglog
                            </span>
                        @elseif($product->stock > 0)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-100">
                                {{ $product->stock }} baglog
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-100">
                                Kosong
                            </span>
                        @endif
                    </td>
                    <td class="px-8 py-4">
                        <div class="flex items-center justify-end space-x-2.5">
                            <a href="{{ route('products.edit', $product) }}" class="inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-50 hover:bg-slate-100 text-slate-600 hover:text-slate-800 border border-slate-200/60 transition-colors">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                </svg>
                                Edit
                            </a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')" class="inline-block">
                                @csrf @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-rose-50 hover:bg-rose-100/80 text-rose-600 hover:text-rose-700 border border-rose-200/60 transition-colors">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-8 py-16 text-center text-slate-400">
                        <div class="flex flex-col items-center justify-center space-y-3">
                            <svg class="w-14 h-14 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            <p class="font-semibold text-slate-500">Belum Ada Produk Terdaftar</p>
                            <p class="text-xs text-slate-400">Gunakan tombol di atas untuk mendaftarkan baglog jamur baru.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Table Pagination Footer -->
    @if($products->hasPages())
    <div class="px-8 py-6 border-t border-slate-50 bg-slate-50/30">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection
