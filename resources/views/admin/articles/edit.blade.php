@extends('layouts.admin')
@section('title', 'Edit Artikel Edukasi')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-[2rem] border border-slate-100 p-8 shadow-sm">
    <div class="border-b border-slate-100 pb-6 mb-8 flex items-center justify-between">
        <div class="flex flex-col">
            <h2 class="text-lg font-bold text-slate-800 tracking-tight">Form Edit Artikel</h2>
            <span class="text-xs text-slate-400 mt-0.5">Ubah materi edukasi budidaya jamur #ART-{{ str_pad($article->id, 4, '0', STR_PAD_LEFT) }}</span>
        </div>
        <a href="{{ route('articles.index') }}" class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </a>
    </div>

    <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-100 text-rose-800 p-5 rounded-2xl mb-8 flex items-start space-x-3" role="alert">
                <svg class="w-5 h-5 text-rose-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <h3 class="font-bold text-rose-900 text-sm">Gagal Menyimpan Perubahan</h3>
                    <ul class="list-disc pl-5 mt-1 text-xs text-rose-700/90 font-medium space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="space-y-6">
            <!-- Title Input -->
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Judul Artikel <span class="text-rose-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $article->title) }}" placeholder="Contoh: 5 Langkah Sukses Budidaya Jamur Tiram untuk Pemula" class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3.5 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-200" required>
            </div>

            <!-- Upload Field & Preview Cover -->
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Gambar Sampul Artikel</label>
                <div class="flex flex-col md:flex-row gap-6 bg-slate-50/50 p-5 rounded-2xl border border-slate-100">
                    @if($article->image)
                        <div class="flex-shrink-0 text-center md:text-left">
                            <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Sampul Saat Ini</span>
                            <img src="{{ $article->image }}" alt="Sampul {{ $article->title }}" class="h-28 w-44 object-cover rounded-2xl border border-slate-200 shadow-sm bg-white mx-auto md:mx-0">
                        </div>
                    @endif
                    <div class="flex-1 flex flex-col justify-center">
                        <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Unggah Sampul Baru (Opsional)</span>
                        <input type="file" name="image" accept="image/*" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-500 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-[10px] file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition-all duration-200">
                        <p class="text-[9px] text-slate-400 mt-2 font-medium leading-relaxed">Biarkan kosong jika tidak ingin mengubah sampul. Format berkas didukung: JPG, PNG, WEBP (Maksimal 10MB).</p>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div>
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Isi Konten Artikel <span class="text-rose-500">*</span></label>
                <textarea name="content" rows="14" placeholder="Tulis panduan atau edukasi secara lengkap di sini..." class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3.5 text-sm text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 focus:outline-none transition-all duration-200 leading-relaxed" required>{{ old('content', $article->content) }}</textarea>
            </div>

            <!-- Action buttons -->
            <div class="pt-6 border-t border-slate-100 flex items-center justify-end space-x-3.5">
                <a href="{{ route('articles.index') }}" class="inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200/80 text-slate-600 hover:text-slate-800 px-6 py-3 rounded-2xl text-sm font-semibold transition-all duration-200">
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
