<x-app-layout>
<x-slot name="header">Detail Artikel</x-slot>

<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        {{-- Cover --}}
        @if($post->cover_image)
        <div class="relative overflow-hidden" style="height:280px">
            <img src="{{ asset($post->cover_image) }}" class="w-full h-full object-cover" alt="">
            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
        </div>
        @endif

        {{-- Header --}}
        <div class="gradient-hero px-8 py-10 text-white">
            <span class="bg-white/20 backdrop-blur text-white text-xs font-semibold px-3 py-1 rounded-full border border-white/30 mb-4 inline-block">
                {{ $post->categori->name }}
            </span>
            <h1 class="text-2xl font-extrabold leading-snug">{{ $post->title }}</h1>
            <div class="flex items-center gap-4 mt-4">
                <p class="text-blue-200 text-xs">{{ $post->created_at->format('d F Y') }}</p>
                <span class="text-blue-200 text-xs">👁 {{ number_format($post->views) }} views</span>
                @if($post->images->count() > 0)
                <span class="text-blue-200 text-xs">📷 {{ $post->images->count() }} foto</span>
                @endif
            </div>
        </div>

        <div class="px-8 py-8">
            <div class="article-body prose prose-slate max-w-none text-slate-700 leading-relaxed">
                {!! $post->body !!}
            </div>

            {{-- Gallery preview --}}
            @if($post->images->count() > 0)
            <div class="mt-8 pt-6 border-t border-slate-100">
                <h3 class="font-bold text-slate-700 mb-3 text-sm">📷 Galeri Foto ({{ $post->images->count() }})</h3>
                <div class="grid grid-cols-4 gap-2">
                    @foreach($post->images as $img)
                    <div class="aspect-square rounded-xl overflow-hidden bg-slate-100">
                        <img src="{{ asset($img->image_path) }}" class="w-full h-full object-cover" alt="{{ $img->caption }}">
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <div class="px-8 py-5 bg-slate-50 border-t border-slate-100 flex items-center gap-3">
            <a href="/dashboard/{{ $post->slug }}/edit"
                class="flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700">
                ✏️ Edit Artikel
            </a>
            <a href="/artikel/{{ $post->slug }}" target="_blank"
                class="flex items-center gap-2 bg-slate-200 text-slate-700 px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-300">
                🌐 Lihat Publik
            </a>
            <a href="/dashboard" class="ml-auto text-slate-500 text-sm hover:underline">← Kembali</a>
        </div>
    </div>
</div>
</x-app-layout>
