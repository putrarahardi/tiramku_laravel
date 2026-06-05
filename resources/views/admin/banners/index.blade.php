@extends('layouts.admin')
@section('title', 'Kelola Banner Header')

@section('content')
<div class="space-y-8">
    <!-- Form Upload Banner -->
    <div class="bg-white rounded-[2rem] border border-slate-100 p-8 shadow-sm overflow-hidden">
        <div class="border-b border-slate-100 pb-5 mb-6">
            <h2 class="text-base font-extrabold text-slate-800 tracking-tight">Unggah Banner Baru</h2>
            <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider mt-0.5">Unggah promosi atau gambar utama baru untuk slide beranda aplikasi</p>
        </div>
        
        @if ($errors->any())
            <div class="bg-rose-50 border border-rose-100 text-rose-800 p-4 rounded-2xl mb-6 flex items-start space-x-2.5 animate-pulse" role="alert">
                <svg class="w-5 h-5 text-rose-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                <span class="text-xs font-semibold leading-relaxed">{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('banners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            
            <!-- Drag & Drop Zone -->
            <div class="border-2 border-dashed border-slate-200 hover:border-emerald-500 rounded-[2rem] p-8 hover:bg-emerald-50/10 transition-all duration-300 flex flex-col items-center justify-center bg-slate-50/30 cursor-pointer group" id="drop-zone">
                <input type="file" name="image" id="file-input" class="hidden" accept="image/*" required>
                
                <!-- Upload Prompt (Visual when empty) -->
                <div class="text-center space-y-3" id="upload-prompt">
                    <div class="w-14 h-14 bg-slate-100 text-slate-400 group-hover:bg-emerald-100 group-hover:text-emerald-600 rounded-2xl flex items-center justify-center mx-auto transition-all duration-300 shadow-inner">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-700 leading-tight">Klik untuk memilih gambar atau seret file ke sini</p>
                        <p class="text-[10px] text-slate-400 font-medium mt-1">Mendukung format JPG, PNG, JPEG, WEBP dengan ukuran maksimal 10MB.</p>
                    </div>
                </div>

                <!-- Preview Container (Visual when file is selected) -->
                <div class="hidden text-center space-y-4 w-full" id="file-preview-container">
                    <div class="relative inline-block rounded-2xl overflow-hidden shadow-md border border-slate-200/60 bg-white">
                        <img id="file-preview" src="#" alt="Preview" class="h-36 object-contain rounded-2xl max-w-sm mx-auto">
                    </div>
                    <div>
                        <p id="file-name" class="text-xs font-bold text-slate-700 truncate max-w-xs mx-auto bg-slate-100/80 px-3.5 py-1.5 rounded-xl"></p>
                        <button type="button" id="remove-file" class="text-rose-600 hover:text-rose-700 text-xs font-bold underline mt-2 block mx-auto transition-colors">Ganti File</button>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end pt-3">
                <button type="submit" class="inline-flex items-center justify-center space-x-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-2xl text-sm font-semibold transition-all duration-300 shadow-lg shadow-emerald-600/15 hover:shadow-xl hover:shadow-emerald-600/25 transform hover:-translate-y-0.5 active:translate-y-0 active:scale-[0.98]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                    </svg>
                    <span>Mulai Unggah</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Grid Banner Aktif -->
    <div class="bg-white rounded-[2rem] border border-slate-100 p-8 shadow-sm overflow-hidden">
        <div class="border-b border-slate-100 pb-5 mb-6">
            <h2 class="text-base font-extrabold text-slate-800 tracking-tight">Daftar Banner Aktif</h2>
            <p class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider mt-0.5">Seluruh slide promosi yang saat ini terpasang di beranda utama aplikasi</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @forelse($banners as $banner)
                <div class="relative group rounded-2xl overflow-hidden shadow-sm border border-slate-100 bg-slate-50 aspect-[16/9] transform hover:shadow-md transition-all duration-300">
                    <img src="{{ $banner->image }}" alt="Banner" class="w-full h-full object-cover">
                    <!-- Hover delete button -->
                    <div class="absolute inset-0 bg-slate-950/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center backdrop-blur-[2px]">
                        <form action="{{ route('banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus banner ini?')" class="transform scale-90 group-hover:scale-100 transition-transform duration-300">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-rose-600 text-white p-3.5 rounded-full hover:bg-rose-700 transition-all duration-200 shadow-lg hover:scale-105 active:scale-95">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <!-- Fallback Banner empty state layout -->
                <div class="col-span-full py-16 text-center text-slate-400 bg-slate-50/50 rounded-[2rem] border border-dashed border-slate-200/80">
                    <div class="flex flex-col items-center justify-center space-y-3">
                        <svg class="w-14 h-14 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <div>
                            <p class="font-bold text-slate-500">Belum Ada Banner Header Aktif</p>
                            <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto leading-relaxed">Maka aplikasi Flutter akan secara otomatis menggunakan fallback gradient hijau bawaan yang dikonfigurasi pada mobile.</p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dropZone = document.getElementById('drop-zone');
        const fileInput = document.getElementById('file-input');
        const uploadPrompt = document.getElementById('upload-prompt');
        const filePreviewContainer = document.getElementById('file-preview-container');
        const filePreview = document.getElementById('file-preview');
        const fileName = document.getElementById('file-name');
        const removeFileBtn = document.getElementById('remove-file');

        // Drag & Drop
        dropZone.addEventListener('click', () => fileInput.click());

        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('border-emerald-500', 'bg-emerald-50/20');
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('border-emerald-500', 'bg-emerald-50/20');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('border-emerald-500', 'bg-emerald-50/20');
            
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                updatePreview(e.dataTransfer.files[0]);
            }
        });

        fileInput.addEventListener('change', (e) => {
            if (fileInput.files.length) {
                updatePreview(fileInput.files[0]);
            }
        });

        removeFileBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            fileInput.value = '';
            filePreviewContainer.classList.add('hidden');
            uploadPrompt.classList.remove('hidden');
        });

        function updatePreview(file) {
            fileName.textContent = file.name;
            const reader = new FileReader();
            reader.onload = function(e) {
                filePreview.src = e.target.result;
                uploadPrompt.classList.add('hidden');
                filePreviewContainer.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
