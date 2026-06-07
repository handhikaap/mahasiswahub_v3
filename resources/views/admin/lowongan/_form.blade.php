@php $l = $lowongan ?? null; @endphp
@php $inp = 'w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none'; @endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Judul Posisi *</label>
        <input type="text" name="judul" value="{{ old('judul', $l?->judul) }}" placeholder="Frontend Developer Intern"
            class="{{ $inp }} @error('judul') border-red-400 @enderror">
        @error('judul')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Nama Perusahaan *</label>
        <input type="text" name="perusahaan" value="{{ old('perusahaan', $l?->perusahaan) }}" placeholder="PT. Contoh Indonesia"
            class="{{ $inp }} @error('perusahaan') border-red-400 @enderror">
        @error('perusahaan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Lokasi *</label>
        <input type="text" name="lokasi" value="{{ old('lokasi', $l?->lokasi) }}" placeholder="Jakarta / Remote"
            class="{{ $inp }} @error('lokasi') border-red-400 @enderror">
        @error('lokasi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Tipe *</label>
        <select name="tipe" class="{{ $inp }} bg-white">
            @foreach(['Magang','Part-time','Full-time','Remote'] as $t)
            <option value="{{ $t }}" @selected(old('tipe', $l?->tipe) === $t)>{{ $t }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Jurusan yang Dicari</label>
        <input type="text" name="prodi" value="{{ old('prodi', $l?->prodi) }}" placeholder="Teknik Informatika / Semua"
            class="{{ $inp }}">
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Deadline</label>
        <input type="date" name="deadline" value="{{ old('deadline', $l?->deadline?->format('Y-m-d')) }}"
            class="{{ $inp }}">
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Link Pendaftaran</label>
        <input type="url" name="link_daftar" value="{{ old('link_daftar', $l?->link_daftar) }}" placeholder="https://..."
            class="{{ $inp }} @error('link_daftar') border-red-400 @enderror">
        @error('link_daftar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Diposting atas nama</label>
        <select name="user_id" class="{{ $inp }} bg-white @error('user_id') border-red-400 @enderror">
            <option value="">-- Pilih User --</option>
            @foreach($users as $u)
            <option value="{{ $u->id }}" @selected(old('user_id', $l?->user_id) == $u->id)>
                {{ $u->name }} ({{ $u->prodi ?? 'Mahasiswa' }})
            </option>
            @endforeach
        </select>
        @error('user_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div>
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Logo Perusahaan</label>
        @if($l?->logo)
        <div class="mb-2 flex items-center gap-2">
            <img src="{{ asset($l->logo) }}" class="w-12 h-12 rounded-xl object-cover border border-slate-200" alt="">
            <span class="text-xs text-slate-400">Logo saat ini</span>
        </div>
        @endif
        <input type="file" name="logo" accept="image/*"
            class="block w-full text-sm text-slate-500 file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
    </div>

    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Deskripsi Pekerjaan *</label>
        <textarea name="deskripsi" rows="5" placeholder="Jelaskan tanggung jawab dan lingkungan kerja..."
            class="{{ $inp }} resize-none @error('deskripsi') border-red-400 @enderror">{{ old('deskripsi', $l?->deskripsi) }}</textarea>
        @error('deskripsi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Persyaratan</label>
        <textarea name="persyaratan" rows="4" placeholder="- Mahasiswa aktif semester 5+&#10;- Menguasai Laravel&#10;- dll..."
            class="{{ $inp }} resize-none">{{ old('persyaratan', $l?->persyaratan) }}</textarea>
    </div>

    <div class="md:col-span-2">
        <label class="flex items-center gap-3 cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $l ? ($l->is_active ? '1' : '0') : '1') == '1' ? 'checked' : '' }}
                class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500">
            <span class="text-sm font-medium text-slate-700">Lowongan aktif (tampil di website)</span>
        </label>
    </div>
</div>
