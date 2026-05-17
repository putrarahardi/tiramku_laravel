@extends('layouts.admin')
@section('title', 'Katalog Produk Baglog')

@section('content')
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
        <h2 class="text-lg font-semibold text-gray-800">Daftar Produk</h2>
        <a href="{{ route('products.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition-colors">
            + Tambah Produk
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm">
                    <th class="px-6 py-3 border-b font-medium">Nama Produk</th>
                    <th class="px-6 py-3 border-b font-medium">Kategori</th>
                    <th class="px-6 py-3 border-b font-medium">Harga</th>
                    <th class="px-6 py-3 border-b font-medium">Stok</th>
                    <th class="px-6 py-3 border-b font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @foreach($products as $product)
                <tr class="hover:bg-gray-50 border-b border-gray-100">
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $product->name }}</td>
                    <td class="px-6 py-4 text-gray-700">{{ $product->category->name ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-900 font-medium">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-gray-700">{{ $product->stock }}</td>
                    <td class="px-6 py-4 flex space-x-4">
                        <a href="{{ route('products.edit', $product) }}" class="text-blue-600 hover:text-blue-800 font-medium">Edit</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $products->links() }}
    </div>
</div>
@endsection
