<x-admin-layout>
<x-slot name="header">Manajemen Lowongan</x-slot>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    {{-- Filter + Tambah --}}
    <div class="p-5 border-b border-slate-100 flex flex-wrap gap-3 items-center">
        <form method="GET" class="flex gap-3 flex-wrap flex-1">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="🔍 Judul atau perusahaan..."
                class="border border-slate-200 rounded-xl px-4 py-2 text-sm flex-1 min-w-40 focus:ring-2 focus:ring-blue-500 outline-none">
            <select name="tipe" class="border border-slate-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                <option value="">Semua Tipe</option>
                @foreach(['Magang','Part-time','Full-time','Remote'] as $t)
                <option value="{{ $t }}" @selected(request('tipe')===$t)>{{ $t }}</option>
                @endforeach
            </select>
            <select name="status" class="border border-slate-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                <option value="">Semua Status</option>
                <option value="aktif" @selected(request('status')==='aktif')>✅ Aktif</option>
                <option value="tutup" @selected(request('status')==='tutup')>❌ Tutup</option>
            </select>
            <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-xl text-sm font-semibold hover:bg-blue-700">Cari</button>
            @if(request()->hasAny(['search','tipe','status']))
            <a href="/admin/lowongan" class="bg-slate-100 text-slate-600 px-4 py-2 rounded-xl text-sm hover:bg-slate-200">Reset</a>
            @endif
        </form>
        <a href="/admin/lowongan/tambah" class="bg-gradient-to-r from-blue-600 to-cyan-600 text-white px-5 py-2 rounded-xl text-sm font-semibold hover:opacity-90 flex items-center gap-2 flex-shrink-0">
            ➕ Tambah Lowongan
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Lowongan</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Tipe</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Poster</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Deadline</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($lowongans as $l)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center flex-shrink-0 overflow-hidden">
                                @if($l->logo)
                                <img src="{{ asset($l->logo) }}" class="w-full h-full object-cover" alt="">
                                @else
                                <span class="text-lg">🏢</span>
                                @endif
                            </div>
                            <div>
                                <p class="font-semibold text-slate-800">{{ Str::limit($l->judul,40) }}</p>
                                <p class="text-xs text-slate-400">{{ $l->perusahaan }} · {{ $l->lokasi }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4">
                        <span class="text-xs px-2.5 py-1 rounded-full border font-semibold {{ $l->tipe_badge }}">{{ $l->tipe }}</span>
                    </td>
                    <td class="px-5 py-4 text-xs text-slate-500">{{ $l->user->name }}</td>
                    <td class="px-5 py-4 text-xs text-slate-400">
                        {{ $l->deadline ? $l->deadline->format('d M Y') : '—' }}
                    </td>
                    <td class="px-5 py-4">
                        <span class="text-xs px-2.5 py-1 rounded-full font-semibold {{ $l->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ $l->is_active ? '✅ Aktif' : '❌ Tutup' }}
                        </span>
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="/admin/lowongan/{{ $l->id }}/edit"
                                class="text-xs bg-amber-50 text-amber-700 border border-amber-200 px-2.5 py-1.5 rounded-lg hover:bg-amber-100 font-medium">✏️</a>
                            <form action="/admin/lowongan/{{ $l->id }}/toggle" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    class="text-xs px-2.5 py-1.5 rounded-lg border font-medium {{ $l->is_active ? 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100' : 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' }}">
                                    {{ $l->is_active ? 'Tutup' : 'Aktifkan' }}
                                </button>
                            </form>
                            <form action="/admin/lowongan/{{ $l->id }}" method="POST" onsubmit="return confirm('Hapus lowongan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs bg-red-50 text-red-600 border border-red-200 px-2.5 py-1.5 rounded-lg hover:bg-red-100 font-medium">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-5 py-16 text-center text-slate-400">
                    <div class="text-4xl mb-2">💼</div>
                    <p>Belum ada lowongan.</p>
                    <a href="/admin/lowongan/tambah" class="inline-block mt-3 bg-blue-600 text-white px-5 py-2 rounded-xl text-sm font-semibold">Tambah Sekarang</a>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($lowongans->hasPages())
    <div class="px-5 py-4 border-t border-slate-100">{{ $lowongans->links() }}</div>
    @endif
</div>
</x-admin-layout>
