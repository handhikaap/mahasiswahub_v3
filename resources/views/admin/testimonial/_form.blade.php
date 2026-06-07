@php $t = $testimonial ?? null; @endphp
@php $inp = 'w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none'; @endphp

{{-- Pilih User --}}
<div>
    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Mahasiswa / Alumni *</label>
    <select name="user_id" class="{{ $inp }} bg-white @error('user_id') border-red-400 @enderror">
        <option value="">-- Pilih User --</option>
        @foreach($users as $u)
        <option value="{{ $u->id }}" @selected(old('user_id', $t?->user_id) == $u->id)>
            {{ $u->name }} — {{ $u->status ?? 'Aktif' }}{{ $u->prodi ? ' · '.$u->prodi : '' }}
        </option>
        @endforeach
    </select>
    @error('user_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    <p class="text-xs text-slate-400 mt-1">Hanya menampilkan user dengan status Alumni atau Bekerja</p>
</div>

{{-- Posisi --}}
<div>
    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Posisi / Pekerjaan Saat Ini</label>
    <input type="text" name="posisi_saat_ini" value="{{ old('posisi_saat_ini', $t?->posisi_saat_ini) }}"
        placeholder="Software Engineer di Gojek"
        class="{{ $inp }}">
</div>

{{-- Isi Testimoni --}}
<div>
    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Isi Testimoni *</label>
    <textarea name="isi" rows="5" placeholder="Tulis testimoni tentang MahasiswaHub..."
        class="{{ $inp }} resize-none @error('isi') border-red-400 @enderror">{{ old('isi', $t?->isi) }}</textarea>
    @error('isi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    <p class="text-xs text-slate-400 mt-1">Minimal 20 karakter</p>
</div>

{{-- Rating --}}
<div>
    <label class="block text-xs font-semibold text-slate-600 mb-2 uppercase tracking-wide">Rating *</label>
    <div class="flex gap-3">
        @for($i=1;$i<=5;$i++)
        <label class="flex items-center gap-1.5 cursor-pointer">
            <input type="radio" name="rating" value="{{ $i }}"
                {{ old('rating', $t?->rating ?? 5) == $i ? 'checked' : '' }}
                class="text-amber-400 focus:ring-amber-400">
            <span class="text-amber-400 text-xl">{{ str_repeat('★',$i) }}</span>
        </label>
        @endfor
    </div>
    @error('rating')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
</div>

{{-- Status Approved --}}
<div class="bg-slate-50 rounded-xl p-4 border border-slate-100">
    <label class="flex items-center gap-3 cursor-pointer">
        <input type="hidden" name="is_approved" value="0">
        <input type="checkbox" name="is_approved" value="1"
            {{ old('is_approved', $t ? ($t->is_approved ? '1' : '0') : '0') == '1' ? 'checked' : '' }}
            class="w-4 h-4 rounded text-emerald-600 focus:ring-emerald-500">
        <div>
            <span class="text-sm font-semibold text-slate-700">Langsung Setujui</span>
            <p class="text-xs text-slate-400 mt-0.5">Testimoni akan langsung tampil di halaman utama</p>
        </div>
    </label>
</div>
