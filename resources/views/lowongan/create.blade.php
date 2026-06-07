<x-layouts title="Post Lowongan">
<div class="max-w-3xl mx-auto px-4 py-10">
    <a href="/lowongan" class="inline-flex items-center gap-2 text-blue-600 text-sm font-medium hover:underline mb-8">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali
    </a>
    <div class="bg-white  rounded-2xl shadow-sm border border-slate-100  overflow-hidden">
        <div class="px-8 py-5 border-b border-slate-100  bg-gradient-to-r from-blue-50 to-cyan-50  ">
            <h2 class="text-xl font-bold text-slate-800 ">💼 Post Lowongan Baru</h2>
            <p class="text-sm text-slate-500 mt-0.5">Bagikan info magang atau lowongan kerja kepada sesama mahasiswa</p>
        </div>
        <form action="/lowongan" method="POST" enctype="multipart/form-data" class="p-8 space-y-5">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Judul Posisi *</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Frontend Developer Intern"
                        class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none @error('judul') border-red-400 @enderror">
                    @error('judul')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Nama Perusahaan *</label>
                    <input type="text" name="perusahaan" value="{{ old('perusahaan') }}" placeholder="PT. Contoh Indonesia"
                        class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none @error('perusahaan') border-red-400 @enderror">
                    @error('perusahaan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Lokasi *</label>
                    <input type="text" name="lokasi" value="{{ old('lokasi') }}" placeholder="Jakarta / Remote"
                        class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none @error('lokasi') border-red-400 @enderror">
                    @error('lokasi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Tipe *</label>
                    <select name="tipe" class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white ">
                        @foreach(['Magang','Part-time','Full-time','Remote'] as $t)
                        <option value="{{ $t }}" @selected(old('tipe')===$t)>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Jurusan yang Dicari</label>
                    <input type="text" name="prodi" value="{{ old('prodi') }}" placeholder="Teknik Informatika / Semua Jurusan"
                        class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Deadline Pendaftaran</label>
                    <input type="date" name="deadline" value="{{ old('deadline') }}"
                        class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Link Pendaftaran</label>
                    <input type="url" name="link_daftar" value="{{ old('link_daftar') }}" placeholder="https://..."
                        class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none @error('link_daftar') border-red-400 @enderror">
                    @error('link_daftar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Logo Perusahaan</label>
                    <input type="file" name="logo" accept="image/*"
                        class="w-full text-sm text-slate-500 file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Deskripsi Pekerjaan *</label>
                    <textarea name="deskripsi" rows="5" placeholder="Jelaskan deskripsi pekerjaan, tanggung jawab, dll..."
                        class="w-full border border-slate-200    rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none resize-none @error('deskripsi') border-red-400 @enderror">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Persyaratan</label>
                    <textarea name="persyaratan" rows="4" placeholder="- Mahasiswa aktif semester 5 ke atas&#10;- Menguasai Laravel / React&#10;- dll..."
                        class="w-full border border-slate-200    rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none resize-none">{{ old('persyaratan') }}</textarea>
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-gradient-to-r from-blue-600 to-cyan-600 text-white px-7 py-3 rounded-xl font-semibold text-sm hover:opacity-90 transition-all shadow-md">
                    🚀 Publikasikan Lowongan
                </button>
                <a href="/lowongan" class="bg-slate-100  text-slate-600  px-6 py-3 rounded-xl font-semibold text-sm hover:bg-slate-200">Batal</a>
            </div>
        </form>
    </div>
</div>
</x-layouts>
