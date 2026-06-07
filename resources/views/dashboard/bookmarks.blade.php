<x-app-layout>
<x-slot name="header">Artikel Tersimpan</x-slot>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($posts as $p)
    <article class="bg-white rounded-2xl shadow-sm border border-slate-100 card-hover overflow-hidden flex flex-col">
        <a href="/artikel/{{ $p->slug }}" class="block relative overflow-hidden bg-slate-100" style="height:180px">
            @if($p->cover_image)
            <img src="{{ asset($p->cover_image) }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500" alt="">
            @else
            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-50 to-cyan-50">
                <span class="text-4xl">📝</span>
            </div>
            @endif
            <div class="absolute top-3 left-3">
                <span class="status-badge px-2.5 py-1 rounded-full {{ $p->categori->color }} bg-white/90 shadow-sm">{{ $p->categori->name }}</span>
            </div>
        </a>
        <div class="p-5 flex flex-col flex-1">
            <h3 class="font-bold text-slate-800 mb-2 line-clamp-2 flex-1">
                <a href="/artikel/{{ $p->slug }}" class="hover:text-blue-600">{{ $p->title }}</a>
            </h3>
            <div class="flex items-center justify-between pt-3 border-t border-slate-100 mt-auto">
                <span class="text-xs text-slate-400">{{ $p->created_at->diffForHumans() }}</span>
                <form action="/bookmark/{{ $p->id }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs text-red-500 hover:underline font-medium">🔖 Hapus Bookmark</button>
                </form>
            </div>
        </div>
    </article>
    @empty
    <div class="col-span-full text-center py-20 bg-white rounded-2xl border border-slate-100">
        <div class="text-6xl mb-4">🔖</div>
        <h3 class="text-xl font-bold text-slate-700 mb-2">Belum Ada Bookmark</h3>
        <p class="text-slate-500 mb-6">Simpan artikel favoritmu dengan menekan tombol bookmark.</p>
        <a href="/artikel" class="bg-blue-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700 inline-block">Jelajahi Artikel</a>
    </div>
    @endforelse
</div>
@if($posts->hasPages())
<div class="mt-6">{{ $posts->links() }}</div>
@endif
</x-app-layout>
