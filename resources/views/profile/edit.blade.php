<x-app-layout>
<x-slot name="header">Profil & Portfolio Saya</x-slot>

<div class="max-w-4xl mx-auto space-y-6">

    {{-- Profile Header --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div style="background:linear-gradient(135deg,#1e3a8a,#1d4ed8,#0ea5e9);" class="h-28"></div>
        <div class="px-8 pb-6">
            <div class="flex items-end gap-5 -mt-12 mb-4">
                <img id="avatar-preview"
                    src="{{ $user->avatar ? asset($user->avatar) : asset('img/avatar_default.png') }}"
                    class="w-24 h-24 rounded-2xl object-cover ring-4 ring-white shadow-lg flex-shrink-0" alt="">
                <div class="pb-2 flex-1 min-w-0">
                    <h2 class="text-xl font-extrabold text-slate-800">{{ $user->name }}</h2>
                    <p class="text-slate-500 text-sm">{{ $user->username }}{{ $user->prodi ? ' · '.$user->prodi : '' }}</p>
                    @if($user->kampus)<p class="text-xs text-slate-400 mt-0.5">🏛️ {{ $user->kampus }}</p>@endif
                </div>
                @if($user->status)
                <span class="pb-2 text-xs font-bold px-3 py-1.5 rounded-full border {{ $user->status_color }} flex-shrink-0">
                    {{ $user->status_icon }} {{ $user->status }}
                </span>
                @endif
            </div>
            @if(Auth::user()->isAdmin())
            <div class="mb-4 inline-flex items-center gap-2 bg-red-50 border border-red-200 px-3 py-1.5 rounded-xl">
                <span class="text-xs font-bold text-red-700">🛡️ Admin MahasiswaHub</span>
                <a href="/admin" class="text-xs text-red-600 hover:underline">→ Admin Panel</a>
            </div>
            @endif
            {{-- Upload avatar --}}
            <form method="POST" action="/upload" enctype="multipart/form-data"
                class="flex items-center gap-4 bg-slate-50 rounded-xl p-4 border border-slate-100">
                @csrf
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Ganti Foto Profil</label>
                    <input type="file" name="avatar" id="avatar" accept="image/*"
                        class="block w-full text-sm text-slate-500 file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                    @error('avatar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-xl text-xs font-semibold hover:bg-blue-700 flex-shrink-0">Upload</button>
            </form>
            @if(session('status')==='avatar-updated')
            <p class="text-emerald-600 text-xs mt-2 font-medium">✅ Foto profil berhasil diperbarui!</p>
            @endif
        </div>
    </div>

    {{-- Info Mahasiswa --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
            <h3 class="font-bold text-slate-800">👨‍🎓 Informasi Mahasiswa</h3>
        </div>
        <form method="POST" action="{{ route('profile.update') }}" class="p-6">
            @csrf @method('patch')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @php $inp = 'w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none'; @endphp
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name',$user->name) }}" required class="{{ $inp }} @error('name') border-red-400 @enderror">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Username *</label>
                    <div class="relative"><span class="absolute left-3 top-2.5 text-slate-400 text-sm">@</span>
                    <input type="text" name="username" value="{{ old('username',$user->username) }}" required class="{{ $inp }} pl-7 @error('username') border-red-400 @enderror"></div>
                    @error('username')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Email *</label>
                    <input type="email" name="email" value="{{ old('email',$user->email) }}" required class="{{ $inp }} @error('email') border-red-400 @enderror">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">NIM</label>
                    <input type="text" name="nim" value="{{ old('nim',$user->nim) }}" placeholder="Nomor Induk Mahasiswa" class="{{ $inp }}">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Program Studi</label>
                    <input type="text" name="prodi" value="{{ old('prodi',$user->prodi) }}" placeholder="Teknik Informatika" class="{{ $inp }}">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">🏛️ Kampus</label>
                    <input type="text" name="kampus" value="{{ old('kampus',$user->kampus) }}" placeholder="Universitas / Institut" class="{{ $inp }}">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">🎓 Angkatan</label>
                    <select name="angkatan" class="{{ $inp }} bg-white">
                        <option value="">-- Pilih Angkatan --</option>
                        @foreach(['2019','2020','2021','2022','2023','2024'] as $thn)
                        <option value="{{ $thn }}" @selected(old('angkatan',$user->angkatan)===$thn)>Angkatan {{ $thn }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Status</label>
                    <select name="status" class="{{ $inp }} bg-white">
                        <option value="Aktif"   @selected(old('status',$user->status)==='Aktif')>📚 Mahasiswa Aktif</option>
                        <option value="Magang"  @selected(old('status',$user->status)==='Magang')>🏢 Sedang Magang</option>
                        <option value="Bekerja" @selected(old('status',$user->status)==='Bekerja')>💼 Sudah Bekerja</option>
                        <option value="Alumni"  @selected(old('status',$user->status)==='Alumni')>🎓 Alumni</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Tempat Magang/Bekerja</label>
                    <input type="text" name="tempat_magang" value="{{ old('tempat_magang',$user->tempat_magang) }}" placeholder="PT / Startup" class="{{ $inp }}">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Instagram</label>
                    <input type="text" name="instagram" value="{{ old('instagram',$user->instagram) }}" placeholder="@username_instagram" class="{{ $inp }}">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">URL LinkedIn</label>
                    <input type="url" name="linkedin" value="{{ old('linkedin',$user->linkedin) }}" placeholder="https://linkedin.com/in/" class="{{ $inp }} @error('linkedin') border-red-400 @enderror">
                    @error('linkedin')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">URL GitHub</label>
                    <input type="url" name="github" value="{{ old('github',$user->github) }}" placeholder="https://github.com/" class="{{ $inp }} @error('github') border-red-400 @enderror">
                    @error('github')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">Bio</label>
                    <textarea name="bio" rows="3" placeholder="Ceritakan sedikit tentang dirimu..." class="{{ $inp }} resize-none">{{ old('bio',$user->bio) }}</textarea>
                </div>
            </div>
            <div class="flex items-center gap-4 pt-5 mt-2 border-t border-slate-100">
                <button type="submit" class="bg-gradient-to-r from-blue-600 to-cyan-600 text-white px-7 py-3 rounded-xl font-semibold text-sm hover:opacity-90 shadow-md">
                    💾 Simpan Profil
                </button>
                @if(session('status')==='profile-updated')
                <p x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false,3000)" class="text-emerald-600 text-sm font-medium">✅ Profil berhasil disimpan!</p>
                @endif
            </div>
        </form>
    </div>

    {{-- PORTFOLIO SECTION --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
            <h3 class="font-bold text-slate-800">💼 Portfolio Saya</h3>
            <span class="text-xs text-slate-400">{{ $user->portfolios->count() }} project</span>
        </div>

        @if(session('portfolio_success'))
        <div class="mx-6 mt-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-3 text-sm flex items-center gap-2">
            ✅ {{ session('portfolio_success') }}
        </div>
        @endif

        {{-- Form Tambah Portfolio --}}
        <div class="p-6 border-b border-slate-100" x-data="{ open: false }">
            <button @click="open = !open"
                class="flex items-center gap-2 text-blue-600 text-sm font-semibold hover:underline">
                <span x-text="open ? '✕ Tutup Form' : '➕ Tambah Project Baru'"></span>
            </button>
            <div x-show="open" x-transition class="mt-4">
                <form action="/portfolio" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @php $inp = 'w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none'; @endphp
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nama Project *</label>
                            <input type="text" name="judul" placeholder="Contoh: Website E-commerce Laravel" required class="{{ $inp }} @error('judul') border-red-400 @enderror">
                            @error('judul')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Link GitHub</label>
                            <input type="url" name="link_github" placeholder="https://github.com/username/repo" class="{{ $inp }} @error('link_github') border-red-400 @enderror">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Link Demo / Website</label>
                            <input type="url" name="link_demo" placeholder="https://project-demo.com" class="{{ $inp }} @error('link_demo') border-red-400 @enderror">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Teknologi yang Digunakan</label>
                            <input type="text" name="teknologi" placeholder="Laravel, React, MySQL (pisah dengan koma)" class="{{ $inp }}">
                            <p class="text-xs text-slate-400 mt-1">Pisahkan dengan koma. Contoh: Laravel, Vue.js, Tailwind</p>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Thumbnail / Screenshot</label>
                            <input type="file" name="thumbnail" accept="image/*"
                                class="block w-full text-sm text-slate-500 file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Deskripsi Project</label>
                            <textarea name="deskripsi" rows="3" placeholder="Jelaskan singkat tentang project ini..." class="{{ $inp }} resize-none"></textarea>
                        </div>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors">
                        💾 Simpan Portfolio
                    </button>
                </form>
            </div>
        </div>

        {{-- Daftar Portfolio --}}
        @forelse($user->portfolios as $port)
        <div class="p-6 border-b border-slate-100 last:border-0" x-data="{ editing: false }">
            {{-- View Mode --}}
            <div x-show="!editing" class="flex items-start gap-4">
                @if($port->thumbnail)
                <img src="{{ asset($port->thumbnail) }}" class="w-20 h-16 rounded-xl object-cover flex-shrink-0 border border-slate-100" alt="">
                @else
                <div class="w-20 h-16 rounded-xl bg-gradient-to-br from-blue-50 to-cyan-50 flex items-center justify-center flex-shrink-0 text-2xl">💻</div>
                @endif
                <div class="flex-1 min-w-0">
                    <h4 class="font-bold text-slate-800">{{ $port->judul }}</h4>
                    @if($port->deskripsi)<p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $port->deskripsi }}</p>@endif
                    @if($port->teknologi_array)
                    <div class="flex flex-wrap gap-1.5 mt-2">
                        @foreach($port->teknologi_array as $tech)
                        <span class="text-xs bg-blue-50 text-blue-600 border border-blue-100 px-2 py-0.5 rounded-full">{{ trim($tech) }}</span>
                        @endforeach
                    </div>
                    @endif
                    <div class="flex gap-2 mt-2">
                        @if($port->link_github)<a href="{{ $port->link_github }}" target="_blank" class="text-xs text-slate-500 hover:text-blue-600">🔗 GitHub</a>@endif
                        @if($port->link_demo)<a href="{{ $port->link_demo }}" target="_blank" class="text-xs text-slate-500 hover:text-blue-600">🌐 Demo</a>@endif
                    </div>
                </div>
                <div class="flex gap-2 flex-shrink-0">
                    <button @click="editing=true" class="text-xs bg-amber-50 text-amber-700 border border-amber-200 px-3 py-1.5 rounded-lg hover:bg-amber-100 font-medium">✏️ Edit</button>
                    <form action="/portfolio/{{ $port->id }}" method="POST" onsubmit="return confirm('Hapus portfolio ini?')">
                        @csrf @method('DELETE')
                        <button class="text-xs bg-red-50 text-red-600 border border-red-200 px-3 py-1.5 rounded-lg hover:bg-red-100 font-medium">🗑️</button>
                    </form>
                </div>
            </div>

            {{-- Edit Mode --}}
            <div x-show="editing" x-transition>
                <form action="/portfolio/{{ $port->id }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf @method('PATCH')
                    @php $inp = 'w-full border border-slate-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none'; @endphp
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div class="md:col-span-2">
                            <input type="text" name="judul" value="{{ $port->judul }}" placeholder="Nama Project" required class="{{ $inp }}">
                        </div>
                        <input type="url" name="link_github" value="{{ $port->link_github }}" placeholder="Link GitHub" class="{{ $inp }}">
                        <input type="url" name="link_demo" value="{{ $port->link_demo }}" placeholder="Link Demo" class="{{ $inp }}">
                        <input type="text" name="teknologi" value="{{ implode(', ', $port->teknologi_array) }}" placeholder="Teknologi (pisah koma)" class="{{ $inp }}">
                        <input type="file" name="thumbnail" accept="image/*"
                            class="block w-full text-sm text-slate-500 file:mr-3 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 cursor-pointer">
                        <div class="md:col-span-2">
                            <textarea name="deskripsi" rows="2" placeholder="Deskripsi" class="{{ $inp }} resize-none">{{ $port->deskripsi }}</textarea>
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-xl text-sm font-semibold hover:bg-blue-700">Simpan</button>
                        <button type="button" @click="editing=false" class="bg-slate-100 text-slate-600 px-5 py-2 rounded-xl text-sm font-semibold hover:bg-slate-200">Batal</button>
                    </div>
                </form>
            </div>
        </div>
        @empty
        <div class="px-6 py-10 text-center text-slate-400">
            <div class="text-4xl mb-2">💼</div>
            <p class="text-sm">Belum ada portfolio. Tambahkan project pertamamu!</p>
        </div>
        @endforelse
    </div>

    {{-- Ubah Password --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
            <h3 class="font-bold text-slate-800">🔒 Ubah Password</h3>
        </div>
        <form method="POST" action="{{ route('password.update') }}" class="p-6">
            @csrf @method('put')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @php $inp = 'w-full border border-slate-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none'; @endphp
                @foreach([['current_password','Password Lama','current-password'],['password','Password Baru','new-password'],['password_confirmation','Konfirmasi','new-password']] as [$name,$label,$auto])
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wide">{{ $label }}</label>
                    <input type="password" name="{{ $name }}" autocomplete="{{ $auto }}" placeholder="••••••••"
                        class="{{ $inp }} @error($name,'updatePassword') border-red-400 @enderror">
                    @error($name,'updatePassword')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                @endforeach
            </div>
            <div class="flex items-center gap-4 mt-5">
                <button type="submit" class="bg-slate-800 text-white px-7 py-3 rounded-xl font-semibold text-sm hover:bg-slate-900">🔒 Ubah Password</button>
                @if(session('status')==='password-updated')
                <p x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false,3000)" class="text-emerald-600 text-sm font-medium">✅ Password berhasil diubah!</p>
                @endif
            </div>
        </form>
    </div>

    {{-- Hapus Akun --}}
    <div class="bg-white rounded-2xl shadow-sm border border-red-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-red-100 bg-red-50">
            <h3 class="font-bold text-red-700">⚠️ Zona Berbahaya</h3>
        </div>
        <div class="p-6">
            <p class="text-sm text-slate-600 mb-4">Menghapus akun bersifat permanen dan tidak dapat dibatalkan.</p>
            <button onclick="document.getElementById('deleteAccountModal').showModal()"
                class="bg-red-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-red-700">🗑️ Hapus Akun</button>
        </div>
    </div>
</div>

<dialog id="deleteAccountModal" class="rounded-2xl shadow-2xl p-0 backdrop:bg-black/50 max-w-md w-full">
    <div class="p-8 text-center">
        <div class="text-5xl mb-3">⚠️</div>
        <h3 class="font-bold text-slate-800 text-xl mb-2">Hapus Akun?</h3>
        <p class="text-slate-500 text-sm mb-5">Tindakan ini tidak dapat dibatalkan. Masukkan password untuk konfirmasi.</p>
        <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-4">
            @csrf @method('delete')
            <input type="password" name="password" placeholder="Masukkan password kamu" required
                class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-red-500 outline-none">
            @error('password','userDeletion')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            <div class="flex gap-3 justify-center">
                <button type="button" onclick="document.getElementById('deleteAccountModal').close()"
                    class="px-6 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-sm font-medium hover:bg-slate-50">Batal</button>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-red-600 text-white text-sm font-semibold hover:bg-red-700">Hapus Permanen</button>
            </div>
        </form>
    </div>
</dialog>

@push('script')
<script>
document.getElementById('avatar').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('avatar-preview').src = e.target.result;
        reader.readAsDataURL(file);
    }
});
</script>
@endpush
</x-app-layout>
