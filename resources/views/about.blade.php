<x-layouts title="Tentang Kami">

<section class="gradient-hero text-white py-20 text-center relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-0 left-1/4 w-80 h-80 bg-cyan-300 rounded-full blur-3xl"></div>
    </div>
    <div class="max-w-3xl mx-auto px-4 relative z-10">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-5">Tentang <span class="text-cyan-300">MahasiswaHub</span></h1>
        <p class="text-lg text-blue-100 leading-relaxed">
            Platform komunitas digital yang menghubungkan mahasiswa aktif, peserta magang, dan alumni dalam satu ekosistem kolaboratif.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-16">
    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-5 gap-5 mb-16">
        @foreach([
            ['icon'=>'👨‍🎓','value'=>$stats['mahasiswa'],'label'=>'Total Mahasiswa'],
            ['icon'=>'📚','value'=>max(0,$stats['mahasiswa']-$stats['magang']-$stats['bekerja']-$stats['alumni']),'label'=>'Mahasiswa Aktif'],
            ['icon'=>'🏢','value'=>$stats['magang'],'label'=>'Sedang Magang'],
            ['icon'=>'💼','value'=>$stats['bekerja'],'label'=>'Sudah Bekerja'],
            ['icon'=>'🎓','value'=>$stats['alumni'],'label'=>'Alumni'],
        ] as $h)
        <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 text-center card-hover">
            <div class="text-3xl mb-2">{{ $h['icon'] }}</div>
            <div class="text-3xl font-extrabold text-slate-800">{{ max(0,$h['value']) }}</div>
            <div class="text-xs text-slate-500 mt-1 font-medium">{{ $h['label'] }}</div>
        </div>
        @endforeach
    </div>

    {{-- Misi --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center mb-20">
        <div>
            <h2 class="text-3xl font-extrabold text-slate-800 mb-5">Misi Kami 🚀</h2>
            <p class="text-slate-600 leading-relaxed mb-5">MahasiswaHub hadir sebagai jembatan antara dunia akademik dan dunia kerja. Kami percaya setiap mahasiswa memiliki cerita dan potensi yang berharga untuk dibagikan.</p>
            <ul class="space-y-3">
                @foreach(['Menghubungkan mahasiswa aktif, peserta magang, dan alumni','Memfasilitasi berbagi pengalaman magang dan dunia kerja','Membangun komunitas kolaboratif yang supportif','Menyediakan platform portofolio dan profil mahasiswa'] as $item)
                <li class="flex items-start gap-3 text-slate-600 text-sm">
                    <span class="w-5 h-5 bg-blue-600 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    {{ $item }}
                </li>
                @endforeach
            </ul>
        </div>
        <div class="grid grid-cols-2 gap-4">
            @foreach([['🤝','Kolaborasi','Saling support antar mahasiswa'],['💡','Inovasi','Berbagi ide dan solusi kreatif'],['📈','Berkembang','Tumbuh bersama komunitas'],['🌟','Inspirasi','Cerita sukses yang menginspirasi']] as $f)
            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 border border-blue-100 rounded-2xl p-5">
                <div class="text-3xl mb-2">{{ $f[0] }}</div>
                <h4 class="font-bold text-slate-800 mb-1">{{ $f[1] }}</h4>
                <p class="text-xs text-slate-500">{{ $f[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Testimoni --}}
    @if(isset($testimonials) && $testimonials->count() > 0)
    <div class="mb-16">
        <h2 class="text-2xl font-bold text-slate-800 mb-6 text-center">Kata Mereka 💬</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($testimonials as $t)
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6">
                <div class="flex mb-3">@for($i=1;$i<=5;$i++)<span class="{{ $i<=$t->rating?'text-amber-400':'text-slate-200' }}">★</span>@endfor</div>
                <p class="text-slate-600 text-sm italic leading-relaxed mb-4">"{{ $t->isi }}"</p>
                <div class="flex items-center gap-3 pt-3 border-t border-slate-100">
                    <img src="{{ $t->user->avatar ? asset($t->user->avatar) : asset('img/avatar_default.png') }}" class="w-10 h-10 rounded-xl object-cover" alt="">
                    <div>
                        <p class="font-semibold text-slate-800 text-sm">{{ $t->user->name }}</p>
                        <p class="text-xs text-slate-400">{{ $t->posisi_saat_ini ?? 'Alumni' }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Topik --}}
    <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-8">
        <h2 class="text-2xl font-bold text-slate-800 mb-6 text-center">Topik Artikel Tersedia</h2>
        <div class="flex flex-wrap justify-center gap-3">
            @foreach($angkatans as $a)
            <a href="/topik/{{ $a->slug }}"
                class="flex items-center gap-2 bg-slate-50 hover:bg-blue-50 border border-slate-200 hover:border-blue-300 rounded-2xl px-5 py-3 transition-all card-hover">
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $a->color }}">{{ $a->name }}</span>
                <span class="text-xs text-slate-400">{{ $a->posts_count }} artikel</span>
            </a>
            @endforeach
        </div>
    </div>
</section>
</x-layouts>
