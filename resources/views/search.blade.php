<x-layouts title="Hasil Pencarian: {{ $q }}">

<div class="max-w-5xl mx-auto px-4 py-10">
    {{-- Search form besar --}}
    <form action="/search" class="mb-10">
        <div class="relative">
            <svg class="absolute left-4 top-4 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="search" name="q" value="{{ $q }}" autofocus
                placeholder="Cari mahasiswa, artikel, lowongan..."
                class="w-full bg-white border border-slate-200 rounded-2xl pl-12 pr-4 py-4 text-base shadow-sm focus:ring-2 focus:ring-blue-500 outline-none">
            <button type="submit" class="absolute right-3 top-2.5 bg-blue-600 text-white px-5 py-2 rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors">Cari</button>
        </div>
    </form>

    @if(strlen($q) < 2)
    <div class="text-center py-20">
        <div class="text-6xl mb-4">🔍</div>
        <h2 class="text-xl font-bold text-slate-700 mb-2">Mulai Pencarian</h2>
        <p class="text-slate-500">Ketik minimal 2 karakter untuk mencari mahasiswa, artikel, atau lowongan.</p>
    </div>
    @else
    {{-- Jumlah hasil --}}
    @php $total = $posts->count() + $users->count() + $lowongans->count(); @endphp
    <p class="text-slate-500 text-sm mb-8">
        Ditemukan <strong class="text-slate-800">{{ $total }} hasil</strong> untuk "<strong class="text-blue-600">{{ $q }}</strong>"
    </p>

    @if($total === 0)
    <div class="text-center py-20 bg-white rounded-2xl border border-slate-100">
        <div class="text-6xl mb-4">😕</div>
        <h2 class="text-xl font-bold text-slate-700 mb-2">Tidak Ada Hasil</h2>
        <p class="text-slate-500 mb-6">Coba gunakan kata kunci yang berbeda.</p>
        <div class="flex flex-wrap justify-center gap-3">
            <a href="/artikel" class="bg-blue-50 text-blue-600 px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-100">Lihat Semua Artikel</a>
            <a href="/mahasiswa" class="bg-slate-100 text-slate-600 px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-200">Lihat Semua Mahasiswa</a>
        </div>
    </div>
    @else

    {{-- Mahasiswa --}}
    @if($users->count() > 0)
    <div class="mb-10">
        <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
            👨‍🎓 Mahasiswa
            <span class="text-sm text-slate-400 font-normal bg-slate-100 px-2.5 py-0.5 rounded-full">{{ $users->count() }}</span>
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($users as $u)
            <a href="/mahasiswa/{{ $u->username }}" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 card-hover flex items-center gap-3">
                <img src="{{ $u->avatar ? asset($u->avatar) : asset('img/avatar_default.png') }}"
                    class="w-12 h-12 rounded-xl object-cover flex-shrink-0 ring-2 ring-slate-100" alt="">
                <div class="min-w-0">
                    <p class="font-semibold text-slate-800 truncate">{{ $u->name }}</p>
                    <p class="text-xs text-slate-500 truncate">{{ $u->prodi ?? 'Mahasiswa' }}</p>
                    @if($u->kampus)
                    <p class="text-xs text-slate-400 truncate">🏛️ {{ $u->kampus }}</p>
                    @endif
                    <span class="status-badge px-2 py-0.5 rounded-full border text-xs mt-1 inline-block {{ $u->status_color }}">{{ $u->status_icon }} {{ $u->status ?? 'Aktif' }}</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Artikel --}}
    @if($posts->count() > 0)
    <div class="mb-10">
        <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
            📝 Artikel
            <span class="text-sm text-slate-400 font-normal bg-slate-100 px-2.5 py-0.5 rounded-full">{{ $posts->count() }}</span>
        </h2>
        <div class="space-y-3">
            @foreach($posts as $p)
            <a href="/artikel/{{ $p->slug }}" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 card-hover flex items-start gap-4">
                <div class="w-20 h-16 rounded-xl overflow-hidden flex-shrink-0 bg-slate-100">
                    @if($p->cover_image)
                    <img src="{{ asset($p->cover_image) }}" class="w-full h-full object-cover" alt="">
                    @else
                    <div class="w-full h-full flex items-center justify-center text-2xl">📝</div>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                        <span class="status-badge px-2 py-0.5 rounded-full text-xs {{ $p->categori->color }}">{{ $p->categori->name }}</span>
                        <span class="text-xs text-slate-400">{{ $p->created_at->diffForHumans() }}</span>
                        <span class="text-xs text-slate-400 ml-auto">👁 {{ number_format($p->views) }}</span>
                    </div>
                    <h3 class="font-semibold text-slate-800 line-clamp-1 hover:text-blue-600">{{ $p->title }}</h3>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-1">{!! strip_tags(Str::limit($p->body,80)) !!}</p>
                </div>
            </a>
            @endforeach
        </div>
        @if($posts->count() >= 8)
        <div class="text-center mt-4">
            <a href="/artikel?search={{ urlencode($q) }}" class="text-blue-600 text-sm font-semibold hover:underline">Lihat semua artikel →</a>
        </div>
        @endif
    </div>
    @endif

    {{-- Lowongan --}}
    @if($lowongans->count() > 0)
    <div class="mb-10">
        <h2 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
            💼 Lowongan
            <span class="text-sm text-slate-400 font-normal bg-slate-100 px-2.5 py-0.5 rounded-full">{{ $lowongans->count() }}</span>
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($lowongans as $l)
            <a href="/lowongan/{{ $l->id }}" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 card-hover flex items-start gap-3">
                <div class="w-12 h-12 rounded-xl bg-slate-100 flex items-center justify-center flex-shrink-0 overflow-hidden">
                    @if($l->logo)
                    <img src="{{ asset($l->logo) }}" class="w-full h-full object-cover" alt="">
                    @else
                    <span class="text-2xl">🏢</span>
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <p class="font-semibold text-slate-800 truncate">{{ $l->judul }}</p>
                    <p class="text-xs text-slate-500">{{ $l->perusahaan }} · {{ $l->lokasi }}</p>
                    <span class="status-badge px-2 py-0.5 rounded-full border text-xs mt-1 inline-block {{ $l->tipe_badge }}">{{ $l->tipe }}</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
    @endif

    @endif {{-- end if total > 0 --}}
    @endif {{-- end if q >= 2 --}}
</div>

</x-layouts>
