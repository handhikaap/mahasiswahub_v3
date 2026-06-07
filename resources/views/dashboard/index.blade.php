<x-app-layout>
<x-slot name="header">Dashboard Artikel</x-slot>

@if(Session::has('success'))
<div class="bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-4 mb-6 flex items-center gap-3">
    <span class="text-xl">✅</span>
    <span class="text-sm font-medium">{{ Session::get('success') }}</span>
</div>
@endif

{{-- Stats mini --}}
<div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <p class="text-xs text-slate-400 font-medium">Total Artikel Saya</p>
        <p class="text-3xl font-extrabold text-slate-800 mt-1">{{ $posts->total() }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <p class="text-xs text-slate-400 font-medium">Status Saya</p>
        <p class="text-xl font-bold text-blue-600 mt-1">{{ Auth::user()->status ?? 'Aktif' }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 col-span-2 md:col-span-1">
        <p class="text-xs text-slate-400 font-medium">Program Studi</p>
        <p class="text-sm font-semibold text-slate-700 mt-1 truncate">{{ Auth::user()->prodi ?? '—' }}</p>
    </div>
</div>

{{-- Table --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
        <h3 class="font-bold text-slate-800">Artikel Saya</h3>
        <a href="/dashboard/create" class="bg-blue-600 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-blue-700 flex items-center gap-2">
            ✏️ Tulis Artikel Baru
        </a>
    </div>

    {{-- Search --}}
    <form method="GET" class="px-6 py-3 border-b border-slate-100 bg-slate-50">
        <div class="flex gap-3">
            <input type="text" name="keywoard" value="{{ request('keywoard') }}" placeholder="🔍 Cari judul artikel..."
                class="flex-1 border border-slate-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            <button type="submit" class="bg-slate-700 text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-slate-800">Cari</button>
            @if(request('keywoard'))
            <a href="/dashboard" class="bg-slate-100 text-slate-600 px-4 py-2 rounded-xl text-sm font-medium hover:bg-slate-200">Reset</a>
            @endif
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">#</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Artikel</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Topik</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Views</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-slate-500 uppercase">Waktu</th>
                    <th class="px-6 py-3 text-right text-xs font-semibold text-slate-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($posts as $post)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 text-slate-400 text-xs">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 max-w-xs">
                        <div class="flex items-center gap-3">
                            @if($post->cover_image)
                            <img src="{{ asset($post->cover_image) }}" class="w-10 h-10 rounded-lg object-cover flex-shrink-0" alt="">
                            @else
                            <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center flex-shrink-0 text-lg">📝</div>
                            @endif
                            <div class="min-w-0">
                                <a href="/artikel/{{ $post->slug }}" target="_blank" class="font-medium text-slate-800 hover:text-blue-600 line-clamp-1 block">{{ $post->title }}</a>
                                @if($post->images->count() > 0)
                                <span class="text-xs text-slate-400">📷 {{ $post->images->count() }} foto</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-xs px-2.5 py-1 rounded-full {{ $post->categori->color }} font-medium">{{ $post->categori->name }}</span>
                    </td>
                    <td class="px-6 py-4 text-slate-500 text-xs">👁 {{ number_format($post->views) }}</td>
                    <td class="px-6 py-4 text-slate-400 text-xs">{{ $post->created_at->diffForHumans() }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center justify-end gap-2">
                            <a href="/dashboard/{{ $post->slug }}" class="text-slate-500 hover:text-blue-600 p-1.5 rounded-lg hover:bg-blue-50 transition-all" title="Lihat">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </a>
                            <a href="/dashboard/{{ $post->slug }}/edit" class="text-slate-500 hover:text-amber-600 p-1.5 rounded-lg hover:bg-amber-50 transition-all" title="Edit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </a>
                            <button type="button" onclick="document.getElementById('del-{{ $post->id }}').showModal()"
                                class="text-slate-500 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition-all" title="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>

                            <dialog id="del-{{ $post->id }}" class="rounded-2xl shadow-2xl p-0 backdrop:bg-black/40 max-w-sm w-full">
                                <div class="p-6 text-center">
                                    <div class="text-5xl mb-3">🗑️</div>
                                    <h3 class="font-bold text-slate-800 mb-2">Hapus Artikel?</h3>
                                    <p class="text-sm text-slate-500 mb-5">"<strong>{{ Str::limit($post->title,40) }}</strong>" akan dihapus permanen termasuk semua fotonya.</p>
                                    <div class="flex gap-3 justify-center">
                                        <button onclick="document.getElementById('del-{{ $post->id }}').close()" class="px-5 py-2 rounded-xl border border-slate-200 text-slate-600 text-sm font-medium hover:bg-slate-50">Batal</button>
                                        <form action="/dashboard/{{ $post->slug }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="px-5 py-2 rounded-xl bg-red-600 text-white text-sm font-semibold hover:bg-red-700">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </dialog>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center text-slate-400">
                        <div class="text-5xl mb-3">📭</div>
                        <p class="font-medium">Belum ada artikel. Mulai tulis sekarang!</p>
                        <a href="/dashboard/create" class="inline-block mt-4 bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700">Tulis Artikel</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($posts->hasPages())
    <div class="px-6 py-4 border-t border-slate-100">{{ $posts->links() }}</div>
    @endif
</div>
</x-app-layout>
