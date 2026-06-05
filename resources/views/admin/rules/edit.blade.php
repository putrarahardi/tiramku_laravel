@extends('layouts.admin')
@section('title', 'Edit Aturan Pakar')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-[2rem] border border-slate-100 p-8 shadow-sm">
    <div class="border-b border-slate-100 pb-6 mb-8 flex items-center justify-between">
        <div class="flex flex-col">
            <h2 class="text-lg font-bold text-slate-800 tracking-tight">Form Edit Aturan Pakar</h2>
            <span class="text-xs text-slate-400 mt-0.5">Ubah kondisi sensor IoT dan instruksi rekomendasi pakar #RULE-{{ str_pad($rule->id, 4, '0', STR_PAD_LEFT) }}</span>
        </div>
        <a href="{{ route('rules.index') }}" class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </a>
    </div>

    <!-- Alert Note Guidelines -->
    <div class="bg-sky-50/60 border border-sky-100 text-sky-800 p-4 rounded-2xl mb-8 flex items-start space-x-3">
        <svg class="w-5 h-5 text-sky-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <p class="text-xs text-sky-700/90 font-medium leading-relaxed">
            <strong>Petunjuk Pengisian:</strong> Kosongkan field batas sensor jika kondisi tersebut tidak membatasi aturan ini (dianggap bernilai bebas atau mencakup semua ambang batas).
        </p>
    </div>

    <form action="{{ route('rules.update', $rule) }}" method="POST">
        @csrf @method('PUT')
        
        <div class="space-y-6">
            <!-- Grid: Sensor Conditions -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Suhu Min -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Batas Suhu Minimal (°C)</label>
                    <input type="number" step="0.1" name="condition_temperature_min" value="{{ $rule->condition_temperature_min }}" placeholder="Contoh: 20.0 (Kosongkan jika bebas)" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-200">
                </div>
                <!-- Suhu Max -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Batas Suhu Maksimal (°C)</label>
                    <input type="number" step="0.1" name="condition_temperature_max" value="{{ $rule->condition_temperature_max }}" placeholder="Contoh: 28.5 (Kosongkan jika bebas)" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-200">
                </div>
                <!-- Kelembapan Min -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Batas Kelembapan Minimal (%)</label>
                    <input type="number" step="0.1" name="condition_humidity_min" value="{{ $rule->condition_humidity_min }}" placeholder="Contoh: 60.0 (Kosongkan jika bebas)" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-200">
                </div>
                <!-- Kelembapan Max -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Batas Kelembapan Maksimal (%)</label>
                    <input type="number" step="0.1" name="condition_humidity_max" value="{{ $rule->condition_humidity_max }}" placeholder="Contoh: 90.0 (Kosongkan jika bebas)" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-200">
                </div>
                <!-- Lokasi -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kondisi Lokasi</label>
                    <input type="text" name="condition_location" value="{{ $rule->condition_location }}" placeholder="Contoh: tertutup / terbuka (Kosongkan jika bebas)" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-200">
                </div>
                <!-- Pencahayaan -->
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Kondisi Pencahayaan</label>
                    <input type="text" name="condition_lighting" value="{{ $rule->condition_lighting }}" placeholder="Contoh: gelap / redup / terang (Kosongkan jika bebas)" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-200">
                </div>
            </div>

            <!-- Recommendation Area -->
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Teks Instruksi / Rekomendasi Pakar <span class="text-rose-500">*</span></label>
                <textarea name="recommendation_text" rows="5" placeholder="Tuliskan petunjuk rinci untuk petani. Contoh: Suhu terlalu panas, aktifkan nozzle kabut air selama 3 menit dan matikan setelah kelembapan mencapai 80%..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-200 leading-relaxed" required>{{ $rule->recommendation_text }}</textarea>
            </div>

            <!-- Action Buttons -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-3.5">
                <a href="{{ route('rules.index') }}" class="inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200/80 text-slate-600 hover:text-slate-800 px-6 py-3 rounded-2xl text-sm font-semibold transition-all duration-200">
                    Batal
                </a>
                <button type="submit" class="inline-flex items-center justify-center space-x-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-2xl text-sm font-semibold transition-all duration-300 shadow-lg shadow-emerald-600/15 hover:shadow-xl hover:shadow-emerald-600/25 transform hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
