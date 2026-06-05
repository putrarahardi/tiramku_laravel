@extends('layouts.admin')
@section('title', 'Edukasi Tanam')

@section('content')
<div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
    <!-- Header of Card -->
    <div class="px-8 py-6 border-b border-slate-50 flex flex-col sm:flex-row sm:justify-between sm:items-center bg-slate-50/50 gap-4">
        <div class="flex flex-col">
            <h2 class="text-lg font-bold text-slate-800 tracking-tight">Daftar Artikel Edukasi</h2>
            <span class="text-xs text-slate-400 mt-0.5">Kelola panduan budidaya jamur tiram dan tips perawatan baglog untuk aplikasi petani</span>
        </div>
        <a href="{{ route('articles.create') }}" class="inline-flex items-center justify-center space-x-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 shadow-lg shadow-emerald-600/15 hover:shadow-xl hover:shadow-emerald-600/25 transform hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98]">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Tambah Artikel</span>
        </a>
    </div>

    <!-- Articles Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-slate-400 text-xs uppercase tracking-wider bg-slate-50/20">
                    <th class="px-8 py-4 font-bold w-36">Sampul</th>
                    <th class="px-8 py-4 font-bold">Judul Artikel</th>
                    <th class="px-8 py-4 font-bold">Cuplikan Konten</th>
                    <th class="px-8 py-4 font-bold">Tanggal Dibuat</th>
                    <th class="px-8 py-4 font-bold w-40 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-slate-700">
                @forelse($articles as $article)
                <tr class="hover:bg-slate-50/80 border-b border-slate-50 transition-colors">
                    <!-- Article Cover Image -->
                    <td class="px-8 py-4">
                        @if($article->image)
                            <img src="{{ $article->image }}" alt="{{ $article->title }}" class="h-16 w-24 object-cover rounded-2xl shadow-sm border border-slate-100 bg-slate-50">
                        @else
                            <div class="h-16 w-24 bg-emerald-50 text-emerald-600 rounded-2xl border border-emerald-100 flex items-center justify-center shadow-inner">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                        @endif
                    </td>

                    <!-- Article Title -->
                    <td class="px-8 py-4 font-bold text-slate-900 leading-tight max-w-xs truncate" title="{{ $article->title }}">
                        {{ $article->title }}
                        <span class="block text-[10px] text-slate-400 font-medium tracking-wide mt-1 uppercase">ID: #ART-{{ str_pad($article->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </td>

                    <!-- Snippet Content -->
                    <td class="px-8 py-4 text-slate-500 font-medium leading-relaxed max-w-md">
                        {{ \Illuminate\Support\Str::limit($article->content, 110) }}
                    </td>

                    <!-- Date Published -->
                    <td class="px-8 py-4 text-slate-400 font-medium">
                        {{ $article->created_at->format('d M Y, H:i') }}
                    </td>

                    <!-- Actions -->
                    <td class="px-8 py-4">
                        <div class="flex items-center justify-end space-x-2.5">
                            <a href="{{ route('articles.edit', $article) }}" class="inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-slate-50 hover:bg-slate-100 text-slate-600 hover:text-slate-800 border border-slate-200/60 transition-colors">
                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                </svg>
                                Edit
                            </a>
                            <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel edukasi ini?')" class="inline-block">
                                @csrf 
                                @method('DELETE')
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            <p class="font-semibold text-slate-500">Belum Ada Artikel Edukasi</p>
                            <p class="text-xs text-slate-400">Klik tombol di atas untuk mulai menulis artikel edukasi budidaya jamur pertama.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Table Pagination Footer -->
    @if($articles->hasPages())
    <div class="px-8 py-6 border-t border-slate-50 bg-slate-50/30">
        {{ $articles->links() }}
    </div>
    @endif
</div>
@endsection
