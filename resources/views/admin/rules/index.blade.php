@extends('layouts.admin')
@section('title', 'Aturan Sistem Pakar')

@section('content')
<div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
    <!-- Header of Card -->
    <div class="px-8 py-6 border-b border-slate-50 flex flex-col sm:flex-row sm:justify-between sm:items-center bg-slate-50/50 gap-4">
        <div class="flex flex-col">
            <h2 class="text-lg font-bold text-slate-800 tracking-tight">Daftar Aturan (Rules)</h2>
            <span class="text-xs text-slate-400 mt-0.5">Atur ambang batas sensor IoT dan rekomendasi penanganan otomatis untuk petani</span>
        </div>
        <a href="{{ route('rules.create') }}" class="inline-flex items-center justify-center space-x-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 shadow-lg shadow-emerald-600/15 hover:shadow-xl hover:shadow-emerald-600/25 transform hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Tambah Aturan</span>
        </a>
    </div>

    <!-- Rules Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-slate-400 text-xs uppercase tracking-wider bg-slate-50/20">
                    <th class="px-8 py-4 font-bold">Kondisi Sensor Suhu</th>
                    <th class="px-8 py-4 font-bold">Kondisi Kelembapan</th>
                    <th class="px-8 py-4 font-bold">Lokasi & Cahaya</th>
                    <th class="px-8 py-4 font-bold w-1/3">Teks Rekomendasi</th>
                    <th class="px-8 py-4 font-bold w-40 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-700">
                @forelse($rules as $rule)
                <tr class="hover:bg-slate-50/80 border-b border-slate-50 transition-colors">
                    <!-- Suhu Badge -->
                    <td class="px-8 py-4 font-semibold">
                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-sky-50 text-sky-700 border border-sky-100 shadow-sm">
                            <svg class="w-3.5 h-3.5 mr-1 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            @if(is_null($rule->condition_temperature_min) && is_null($rule->condition_temperature_max))
                                Bebas Suhu
                            @else
                                {{ $rule->condition_temperature_min ?? '*' }}°C - {{ $rule->condition_temperature_max ?? '*' }}°C
                            @endif
                        </span>
                    </td>

                    <!-- Kelembapan Badge -->
                    <td class="px-8 py-4 font-semibold">
                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100 shadow-sm">
                            <svg class="w-3.5 h-3.5 mr-1 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                            </svg>
                            @if(is_null($rule->condition_humidity_min) && is_null($rule->condition_humidity_max))
                                Bebas Kelembapan
                            @else
                                {{ $rule->condition_humidity_min ?? '*' }}% - {{ $rule->condition_humidity_max ?? '*' }}%
                            @endif
                        </span>
                    </td>

                    <!-- Lokasi & Cahaya Badge -->
                    <td class="px-8 py-4 font-semibold">
                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-100 shadow-sm">
                            <svg class="w-3.5 h-3.5 mr-1 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m0-12.728l.707.707m12.728 12.728l-.707.707M12 8a4 4 0 100 8 4 4 0 000-8z"></path>
                            </svg>
                            {{ ucfirst($rule->condition_location ?? '*') }} / {{ ucfirst($rule->condition_lighting ?? '*') }}
                        </span>
                    </td>

                    <!-- Rekomendasi Text -->
                    <td class="px-8 py-4 font-medium text-slate-700 max-w-md" title="{{ $rule->recommendation_text }}">
                        <div class="flex items-start">
                            <svg class="w-4 h-4 text-emerald-500 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 13V5a2 2 0 00-2-2H4a2 2 0 00-2 2v8a2 2 0 002 2h3l3 3 3-3h3a2 2 0 002-2zM5 7a1 1 0 011-1h8a1 1 0 110 2H6a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                            </svg>
                            <span class="truncate">{{ \Illuminate\Support\Str::limit($rule->recommendation_text, 65) }}</span>
                        </div>
                    </td>

                    <!-- Actions -->
                    <td class="px-8 py-4">
                        <div class="flex items-center justify-end space-x-2.5">
                            <a href="{{ route('rules.edit', $rule) }}" class="inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-50 hover:bg-slate-100 text-slate-600 hover:text-slate-800 border border-slate-200/60 transition-colors">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                </svg>
                                Edit
                            </a>
                            <form action="{{ route('rules.destroy', $rule) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus aturan sistem pakar ini?')" class="inline-block">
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
                    <td colspan="5" class="px-8 py-16 text-center text-slate-400">
                        <div class="flex flex-col items-center justify-center space-y-3">
                            <svg class="w-14 h-14 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                            </svg>
                            <p class="font-semibold text-slate-500">Belum Ada Aturan Terdaftar</p>
                            <p class="text-xs text-slate-400">Aturan sistem pakar akan mengevaluasi suhu & kelembapan dari perangkat IoT untuk memberi instruksi siram otomatis.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Table Pagination Footer -->
    @if($rules->hasPages())
    <div class="px-8 py-6 border-t border-slate-50 bg-slate-50/30">
        {{ $rules->links() }}
    </div>
    @endif
</div>
@endsection
