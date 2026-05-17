@extends('layouts.admin')
@section('title', 'Edit Aturan Pakar')

@section('content')
<div class="bg-white rounded-xl shadow-sm p-6 max-w-3xl">
    <form action="{{ route('rules.update', $rule) }}" method="POST">
        @csrf @method('PUT')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Suhu Min (°C)</label>
                <input type="number" step="0.1" name="condition_temperature_min" value="{{ $rule->condition_temperature_min }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-green-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Suhu Max (°C)</label>
                <input type="number" step="0.1" name="condition_temperature_max" value="{{ $rule->condition_temperature_max }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-green-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kelembapan Min (%)</label>
                <input type="number" step="0.1" name="condition_humidity_min" value="{{ $rule->condition_humidity_min }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-green-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kelembapan Max (%)</label>
                <input type="number" step="0.1" name="condition_humidity_max" value="{{ $rule->condition_humidity_max }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-green-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Lokasi (tertutup/terbuka)</label>
                <input type="text" name="condition_location" value="{{ $rule->condition_location }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-green-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pencahayaan (gelap/redup/terang)</label>
                <input type="text" name="condition_lighting" value="{{ $rule->condition_lighting }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-green-500">
            </div>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Teks Rekomendasi</label>
            <textarea name="recommendation_text" rows="4" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-green-500" required>{{ $rule->recommendation_text }}</textarea>
        </div>
        <div class="pt-4 flex space-x-3 border-t">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700">Update Aturan</button>
            <a href="{{ route('rules.index') }}" class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg font-medium hover:bg-gray-200">Batal</a>
        </div>
    </form>
</div>
@endsection
