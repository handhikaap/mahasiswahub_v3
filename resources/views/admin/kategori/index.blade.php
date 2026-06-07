<x-admin-layout>
<x-slot name="header">Manajemen Topik / Kategori</x-slot>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1">
        <div class="bg-white  rounded-2xl shadow-sm border border-slate-100  p-6">
            <h3 class="font-bold text-slate-800  mb-5">➕ Tambah Topik Baru</h3>
            <form action="/admin/kategori" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5">Nama Topik</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Tips Kuliah"
                        class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none @error('name') border-red-400 @enderror">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5">Warna Badge</label>
                    <select name="color" class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white ">
                        <option value="bg-blue-100 text-blue-700">🔵 Biru</option>
                        <option value="bg-amber-100 text-amber-700">🟡 Kuning</option>
                        <option value="bg-emerald-100 text-emerald-700">🟢 Hijau</option>
                        <option value="bg-rose-100 text-rose-700">🔴 Merah</option>
                        <option value="bg-purple-100 text-purple-700">🟣 Ungu</option>
                        <option value="bg-cyan-100 text-cyan-700">🩵 Cyan</option>
                        <option value="bg-orange-100 text-orange-700">🟠 Orange</option>
                        <option value="bg-pink-100 text-pink-700">🩷 Pink</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-xl font-semibold text-sm hover:bg-blue-700 transition-colors">Tambah Topik</button>
            </form>
        </div>
    </div>
    <div class="lg:col-span-2">
        <div class="bg-white  rounded-2xl shadow-sm border border-slate-100  overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 ">
                <h3 class="font-bold text-slate-800 ">📋 Semua Topik ({{ $kategoris->count() }})</h3>
            </div>
            <div class="divide-y divide-slate-100 dark:divide-slate-700">
                @forelse($kategoris as $kat)
                <div class="px-6 py-4" x-data="{ editing: false }">
                    <div x-show="!editing" class="flex items-center gap-4">
                        <span class="text-xs font-semibold px-3 py-1.5 rounded-full {{ $kat->color }}">{{ $kat->name }}</span>
                        <span class="text-xs text-slate-400">{{ $kat->posts_count }} artikel</span>
                        <div class="ml-auto flex items-center gap-2">
                            <button @click="editing=true" class="text-xs bg-amber-50  text-amber-600 border border-amber-200 px-3 py-1.5 rounded-lg hover:bg-amber-100 font-medium">✏️ Edit</button>
                            <form action="/admin/kategori/{{ $kat->id }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs bg-red-50  text-red-600 border border-red-200 px-3 py-1.5 rounded-lg hover:bg-red-100 font-medium">🗑️ Hapus</button>
                            </form>
                        </div>
                    </div>
                    <div x-show="editing">
                        <form action="/admin/kategori/{{ $kat->id }}" method="POST" class="flex gap-3 flex-wrap">
                            @csrf @method('PATCH')
                            <input type="text" name="name" value="{{ $kat->name }}" class="border border-slate-200    rounded-xl px-3 py-2 text-sm flex-1 min-w-32 focus:ring-2 focus:ring-blue-500 outline-none">
                            <select name="color" class="border border-slate-200    rounded-xl px-3 py-2 text-sm outline-none bg-white ">
                                @foreach(['bg-blue-100 text-blue-700'=>'🔵 Biru','bg-amber-100 text-amber-700'=>'🟡 Kuning','bg-emerald-100 text-emerald-700'=>'🟢 Hijau','bg-rose-100 text-rose-700'=>'🔴 Merah','bg-purple-100 text-purple-700'=>'🟣 Ungu','bg-cyan-100 text-cyan-700'=>'🩵 Cyan','bg-orange-100 text-orange-700'=>'🟠 Orange','bg-pink-100 text-pink-700'=>'🩷 Pink'] as $val=>$lbl)
                                <option value="{{ $val }}" @selected($kat->color===$val)>{{ $lbl }}</option>
                                @endforeach
                            </select>
                            <div class="flex gap-2">
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-blue-700">Simpan</button>
                                <button type="button" @click="editing=false" class="bg-slate-100  text-slate-600  px-4 py-2 rounded-xl text-sm">Batal</button>
                            </div>
                        </form>
                    </div>
                </div>
                @empty
                <div class="px-6 py-12 text-center text-slate-400"><div class="text-4xl mb-2">📭</div><p>Belum ada topik.</p></div>
                @endforelse
            </div>
        </div>
    </div>
</div>
</x-admin-layout>
