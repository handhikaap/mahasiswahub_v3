<x-app-layout>
    <x-slot name="header">Tulis Artikel Baru</x-slot>

    @push('style')
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet"/>
    <style>
        .ql-editor { min-height:280px; font-family:'Plus Jakarta Sans',sans-serif; font-size:15px; line-height:1.7; }
        .ql-toolbar { border-radius:12px 12px 0 0 !important; border-color:#e2e8f0 !important; background:#f8fafc; }
        .ql-container { border-radius:0 0 12px 12px !important; border-color:#e2e8f0 !important; }
        .drop-zone { border:2px dashed #cbd5e1; border-radius:12px; transition:all 0.2s; cursor:pointer; }
        .drop-zone:hover, .drop-zone.drag-over { border-color:#3b82f6; background:#eff6ff; }
        .preview-thumb { position:relative; aspect-ratio:1; border-radius:10px; overflow:hidden; background:#f1f5f9; }
        .preview-thumb img { width:100%; height:100%; object-fit:cover; }
        .preview-thumb .remove-btn { position:absolute; top:4px; right:4px; width:22px; height:22px; background:rgba(220,38,38,0.85); color:white; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:12px; cursor:pointer; line-height:1; }
    </style>
    @endpush

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
            <div class="px-8 py-5 border-b border-slate-100 bg-gradient-to-r from-blue-50 to-cyan-50">
                <h2 class="text-xl font-bold text-slate-800">✏️ Tulis Artikel Baru</h2>
                <p class="text-sm text-slate-500 mt-0.5">Bagikan pengalaman, tips, atau cerita kamu dengan sesama mahasiswa</p>
            </div>

            <form action="/dashboard" method="POST" enctype="multipart/form-data" id="post-form" class="p-8 space-y-6">
                @csrf

                {{-- Judul --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Judul Artikel <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" autofocus
                        placeholder="Contoh: Pengalaman Magang di Perusahaan Startup..."
                        class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none @error('title') border-red-400 bg-red-50 @enderror">
                    @error('title')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                {{-- Topik --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Topik <span class="text-red-500">*</span></label>
                    <select name="categori_id" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white @error('categori_id') border-red-400 @enderror">
                        <option value="">-- Pilih Topik --</option>
                        @foreach(App\Models\Categori::all() as $cat)
                        <option value="{{ $cat->id }}" @selected(old('categori_id')==$cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('categori_id')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                {{-- Cover Image --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">
                        🖼️ Cover Artikel
                        <span class="text-slate-400 text-xs font-normal ml-1">(opsional, tampil di daftar artikel)</span>
                    </label>
                    <div class="drop-zone p-5 text-center" onclick="document.getElementById('cover_input').click()" id="cover-dropzone">
                        <div id="cover-placeholder">
                            <div class="text-4xl mb-2">🖼️</div>
                            <p class="text-sm text-slate-500 font-medium">Klik atau drag foto cover di sini</p>
                            <p class="text-xs text-slate-400 mt-1">JPG, PNG, WebP • Maks 2MB</p>
                        </div>
                        <div id="cover-preview" class="hidden">
                            <img id="cover-preview-img" src="" class="max-h-48 mx-auto rounded-xl object-cover shadow-md" alt="">
                            <p class="text-xs text-green-600 mt-2 font-medium">✅ Cover dipilih — klik untuk ganti</p>
                        </div>
                    </div>
                    <input type="file" name="cover_image" id="cover_input" accept="image/*" class="hidden"
                        onchange="previewCover(this)">
                    @error('cover_image')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                {{-- Isi Artikel --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Isi Artikel <span class="text-red-500">*</span></label>
                    <textarea id="body" name="body" class="hidden">{{ old('body') }}</textarea>
                    <div id="editor"></div>
                    @error('body')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                {{-- Gallery Photos --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">
                        📷 Galeri Foto
                        <span class="text-slate-400 text-xs font-normal ml-1">(opsional, bisa upload banyak foto)</span>
                    </label>
                    <p class="text-xs text-slate-400 mb-3">Foto-foto ini akan tampil sebagai galeri di bawah isi artikel</p>

                    <div class="drop-zone p-5 text-center mb-4" onclick="document.getElementById('gallery_input').click()" id="gallery-dropzone">
                        <div class="text-3xl mb-1">📸</div>
                        <p class="text-sm text-slate-500 font-medium">Klik untuk pilih foto galeri</p>
                        <p class="text-xs text-slate-400 mt-1">Bisa pilih banyak foto sekaligus • Maks 2MB per foto</p>
                    </div>
                    <input type="file" name="gallery[]" id="gallery_input" accept="image/*" multiple class="hidden"
                        onchange="previewGallery(this)">

                    <div id="gallery-previews" class="grid grid-cols-4 gap-3 mt-3"></div>
                    @error('gallery.*')<p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>@enderror
                </div>

                {{-- Actions --}}
                <div class="flex gap-3 pt-2 border-t border-slate-100">
                    <button type="submit"
                        class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-cyan-600 text-white px-7 py-3 rounded-xl font-semibold text-sm hover:opacity-90 transition-all shadow-md">
                        🚀 Publikasikan Artikel
                    </button>
                    <a href="/dashboard" class="flex items-center gap-2 bg-slate-100 text-slate-600 px-6 py-3 rounded-xl font-semibold text-sm hover:bg-slate-200">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    @push('script')
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
    <script>
    // Quill editor
    const quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: 'Tulis isi artikelmu di sini...',
        modules: {
            toolbar: [
                [{ header: [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['blockquote', 'code-block'],
                ['link', 'image'],
                ['clean']
            ]
        }
    });
    const oldBody = document.querySelector('#body').value;
    if (oldBody) quill.root.innerHTML = oldBody;

    document.querySelector('#post-form').addEventListener('submit', function(e) {
        e.preventDefault();
        document.querySelector('#body').value = quill.root.innerHTML;
        this.submit();
    });

    // Cover preview
    function previewCover(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('cover-preview-img').src = e.target.result;
                document.getElementById('cover-placeholder').classList.add('hidden');
                document.getElementById('cover-preview').classList.remove('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Gallery preview
    let galleryFiles = [];
    function previewGallery(input) {
        galleryFiles = [...galleryFiles, ...Array.from(input.files)];
        renderGalleryPreviews();
    }

    function renderGalleryPreviews() {
        const container = document.getElementById('gallery-previews');
        container.innerHTML = '';
        galleryFiles.forEach((file, idx) => {
            const reader = new FileReader();
            reader.onload = e => {
                const div = document.createElement('div');
                div.className = 'preview-thumb';
                div.innerHTML = `
                    <img src="${e.target.result}" alt="">
                    <div class="remove-btn" onclick="removeGalleryImg(${idx})">✕</div>
                `;
                container.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
        // Update file input dengan DataTransfer
        updateGalleryInput();
    }

    function removeGalleryImg(idx) {
        galleryFiles.splice(idx, 1);
        renderGalleryPreviews();
    }

    function updateGalleryInput() {
        const dt = new DataTransfer();
        galleryFiles.forEach(f => dt.items.add(f));
        document.getElementById('gallery_input').files = dt.files;
    }
    </script>
    @endpush
</x-app-layout>
