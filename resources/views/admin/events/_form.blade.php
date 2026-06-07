@php $e = $event ?? null; $inp = 'w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none'; @endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Judul Event *</label>
        <input type="text" name="judul" value="{{ old('judul',$e?->judul) }}" placeholder="Contoh: Seminar Nasional AI 2026"
            class="{{ $inp }} @error('judul') border-red-400 @enderror">
        @error('judul')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Tipe Event *</label>
        <select name="tipe" class="{{ $inp }} bg-white">
            @foreach(['Seminar','Webinar','Lomba','Workshop','Pameran','Lainnya'] as $t)
            <option value="{{ $t }}" @selected(old('tipe',$e?->tipe)===$t)>{{ $t }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Penyelenggara</label>
        <input type="text" name="penyelenggara" value="{{ old('penyelenggara',$e?->penyelenggara) }}" placeholder="Nama institusi / organisasi"
            class="{{ $inp }}">
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Tanggal & Jam Mulai *</label>
        <input type="datetime-local" name="tanggal_mulai"
            value="{{ old('tanggal_mulai', $e?->tanggal_mulai?->format('Y-m-d\TH:i')) }}"
            class="{{ $inp }} @error('tanggal_mulai') border-red-400 @enderror">
        @error('tanggal_mulai')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Tanggal & Jam Selesai</label>
        <input type="datetime-local" name="tanggal_selesai"
            value="{{ old('tanggal_selesai', $e?->tanggal_selesai?->format('Y-m-d\TH:i')) }}"
            class="{{ $inp }}">
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Lokasi</label>
        <input type="text" name="lokasi" value="{{ old('lokasi',$e?->lokasi) }}" placeholder="Gedung / Online / Zoom"
            class="{{ $inp }}">
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Link Pendaftaran</label>
        <input type="url" name="link_daftar" value="{{ old('link_daftar',$e?->link_daftar) }}" placeholder="https://..."
            class="{{ $inp }} @error('link_daftar') border-red-400 @enderror">
        @error('link_daftar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Deskripsi *</label>
        <textarea name="deskripsi" rows="6" placeholder="Jelaskan detail event, tujuan, dan informasi penting lainnya..."
            class="{{ $inp }} resize-none @error('deskripsi') border-red-400 @enderror">{{ old('deskripsi',$e?->deskripsi) }}</textarea>
        @error('deskripsi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Poster / Flyer</label>
        @if($e?->poster)
        <div class="mb-3 flex items-center gap-3">
            <img src="{{ asset($e->poster) }}" class="h-24 rounded-xl object-cover border border-slate-200" alt="">
            <span class="text-xs text-slate-400">Poster saat ini</span>
        </div>
        @endif
        <input type="file" name="poster" accept="image/*"
            class="block w-full text-sm text-slate-500 file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
        <p class="text-xs text-slate-400 mt-1">JPG, PNG, WebP · Maks 2MB · Rekomendasi 1080x1080px atau 1080x1350px</p>
    </div>

    <div class="md:col-span-2">
        <label class="flex items-center gap-3 cursor-pointer bg-slate-50 rounded-xl p-4 border border-slate-100">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1"
                {{ old('is_published', $e ? ($e->is_published ? '1' : '0') : '0') == '1' ? 'checked' : '' }}
                class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500">
            <div>
                <span class="text-sm font-semibold text-slate-700">Publikasikan Event</span>
                <p class="text-xs text-slate-400 mt-0.5">Event akan tampil di halaman publik jika dicentang</p>
            </div>
        </label>
    </div>
</div>
