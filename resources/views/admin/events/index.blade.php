<x-admin-layout>
<x-slot name="header">Manajemen Event</x-slot>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <div class="p-5 border-b border-slate-100 flex flex-wrap gap-3 items-center">
        <form method="GET" class="flex gap-3 flex-wrap flex-1">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="🔍 Cari event..."
                class="border border-slate-200 rounded-xl px-4 py-2 text-sm flex-1 min-w-40 focus:ring-2 focus:ring-blue-500 outline-none">
            <select name="tipe" class="border border-slate-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                <option value="">Semua Tipe</option>
                @foreach(['Seminar','Webinar','Lomba','Workshop','Pameran','Lainnya'] as $t)
                <option value="{{ $t }}" @selected(request('tipe')===$t)>{{ $t }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-xl text-sm font-semibold hover:bg-blue-700">Cari</button>
        </form>
        <a href="/admin/events/tambah" class="bg-gradient-to-r from-blue-600 to-cyan-600 text-white px-5 py-2 rounded-xl text-sm font-semibold hover:opacity-90 flex-shrink-0">
            ➕ Tambah Event
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Event</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Tipe</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Tanggal</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Status</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($events as $e)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center flex-shrink-0 overflow-hidden text-xl">
                                @if($e->poster)
                                <img src="{{ asset($e->poster) }}" class="w-full h-full object-cover" alt="">
                                @else
                                {{ $e->tipe_icon }}
                                @endif
                            </div>
                            <div>
                                <p class="font-semibold text-slate-800">{{ Str::limit($e->judul,40) }}</p>
                                <p class="text-xs text-slate-400">{{ $e->penyelenggara ?? '-' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-4">
                        <span class="text-xs px-2.5 py-1 rounded-full border font-semibold {{ $e->tipe_badge }}">{{ $e->tipe }}</span>
                    </td>
                    <td class="px-5 py-4">
                        <p class="text-sm text-slate-700">{{ $e->tanggal_mulai->format('d M Y') }}</p>
                        <p class="text-xs text-slate-400">{{ $e->tanggal_mulai->format('H:i') }} WIB</p>
                    </td>
                    <td class="px-5 py-4">
                        <span class="text-xs px-2.5 py-1 rounded-full font-semibold {{ $e->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $e->is_published ? '✅ Publik' : '⏳ Draft' }}
                        </span>
                        @if($e->isPast())
                        <span class="text-xs bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full ml-1">Selesai</span>
                        @endif
                    </td>
                    <td class="px-5 py-4">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="/admin/events/{{ $e->id }}/edit"
                                class="text-xs bg-amber-50 text-amber-700 border border-amber-200 px-2.5 py-1.5 rounded-lg hover:bg-amber-100 font-medium">✏️</a>
                            <form action="/admin/events/{{ $e->id }}/toggle" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    class="text-xs px-2.5 py-1.5 rounded-lg border font-medium {{ $e->is_published ? 'bg-slate-50 text-slate-600 border-slate-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200' }}">
                                    {{ $e->is_published ? 'Sembunyikan' : 'Publikasikan' }}
                                </button>
                            </form>
                            <form action="/admin/events/{{ $e->id }}" method="POST" onsubmit="return confirm('Hapus event ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs bg-red-50 text-red-600 border border-red-200 px-2.5 py-1.5 rounded-lg hover:bg-red-100 font-medium">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-16 text-center text-slate-400">
                    <div class="text-4xl mb-2">📭</div>
                    <p>Belum ada event.</p>
                    <a href="/admin/events/tambah" class="inline-block mt-3 bg-blue-600 text-white px-5 py-2 rounded-xl text-sm font-semibold">Tambah Sekarang</a>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($events->hasPages())
    <div class="px-5 py-4 border-t border-slate-100">{{ $events->links() }}</div>
    @endif
</div>
</x-admin-layout>
