@extends('layouts.admin')
@section('title', 'Aturan Sistem Pakar')

@section('content')
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
        <h2 class="text-lg font-semibold text-gray-800">Daftar Aturan (Rules)</h2>
        <a href="{{ route('rules.create') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition-colors">
            + Tambah Aturan
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-sm">
                    <th class="px-6 py-3 border-b font-medium">Suhu (°C)</th>
                    <th class="px-6 py-3 border-b font-medium">Kelembapan (%)</th>
                    <th class="px-6 py-3 border-b font-medium">Lokasi / Cahaya</th>
                    <th class="px-6 py-3 border-b font-medium w-1/3">Rekomendasi</th>
                    <th class="px-6 py-3 border-b font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @foreach($rules as $rule)
                <tr class="hover:bg-gray-50 border-b border-gray-100">
                    <td class="px-6 py-4 text-gray-700">
                        {{ $rule->condition_temperature_min ?? '*' }} - {{ $rule->condition_temperature_max ?? '*' }}
                    </td>
                    <td class="px-6 py-4 text-gray-700">
                        {{ $rule->condition_humidity_min ?? '*' }} - {{ $rule->condition_humidity_max ?? '*' }}
                    </td>
                    <td class="px-6 py-4 text-gray-700">
                        {{ $rule->condition_location ?? '*' }} / {{ $rule->condition_lighting ?? '*' }}
                    </td>
                    <td class="px-6 py-4 text-gray-900" title="{{ $rule->recommendation_text }}">
                        {{ \Illuminate\Support\Str::limit($rule->recommendation_text, 50) }}
                    </td>
                    <td class="px-6 py-4 flex space-x-4">
                        <a href="{{ route('rules.edit', $rule) }}" class="text-blue-600 hover:text-blue-800 font-medium">Edit</a>
                        <form action="{{ route('rules.destroy', $rule) }}" method="POST" onsubmit="return confirm('Hapus rule ini?')">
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
        {{ $rules->links() }}
    </div>
</div>
@endsection
