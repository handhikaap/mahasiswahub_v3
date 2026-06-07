<x-admin-layout>
<x-slot name="header">Manajemen Testimoni</x-slot>

<div class="flex justify-between items-center mb-5">
    <div class="flex gap-3">
        <a href="/admin/testimoni" class="px-4 py-2 rounded-xl text-sm font-semibold {{ !request('status') ? 'bg-blue-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            Semua ({{ \App\Models\Testimonial::count() }})
        </a>
        <a href="/admin/testimoni?status=approved" class="px-4 py-2 rounded-xl text-sm font-semibold {{ request('status')==='approved' ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            ✅ Disetujui ({{ \App\Models\Testimonial::where('is_approved',true)->count() }})
        </a>
        <a href="/admin/testimoni?status=pending" class="px-4 py-2 rounded-xl text-sm font-semibold {{ request('status')==='pending' ? 'bg-amber-500 text-white' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            ⏳ Pending ({{ \App\Models\Testimonial::where('is_approved',false)->count() }})
        </a>
    </div>
    <a href="/admin/testimoni/tambah" class="bg-gradient-to-r from-blue-600 to-cyan-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 flex items-center gap-2">
        ➕ Tambah Testimoni
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    @forelse($testimonials as $t)
    <div class="bg-white rounded-2xl shadow-sm border {{ $t->is_approved ? 'border-emerald-200' : 'border-amber-200' }} overflow-hidden">
        {{-- Header --}}
        <div class="px-5 py-4 {{ $t->is_approved ? 'bg-emerald-50' : 'bg-amber-50' }} border-b {{ $t->is_approved ? 'border-emerald-100' : 'border-amber-100' }} flex items-center justify-between">
            <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $t->is_approved ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                {{ $t->is_approved ? '✅ Disetujui' : '⏳ Pending' }}
            </span>
            <div class="flex gap-1.5">
                <a href="/admin/testimoni/{{ $t->id }}/edit"
                    class="text-xs bg-white text-amber-700 border border-amber-200 px-2.5 py-1.5 rounded-lg hover:bg-amber-50 font-medium">✏️ Edit</a>
                <form action="/admin/testimoni/{{ $t->id }}/approve" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit"
                        class="text-xs px-2.5 py-1.5 rounded-lg border font-medium {{ $t->is_approved ? 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' : 'bg-white text-emerald-700 border-emerald-200 hover:bg-emerald-50' }}">
                        {{ $t->is_approved ? 'Sembunyikan' : '✅ Setujui' }}
                    </button>
                </form>
                <form action="/admin/testimoni/{{ $t->id }}" method="POST" onsubmit="return confirm('Hapus testimoni?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs bg-white text-red-600 border border-red-200 px-2.5 py-1.5 rounded-lg hover:bg-red-50 font-medium">🗑️</button>
                </form>
            </div>
        </div>

        {{-- Content --}}
        <div class="p-5">
            <div class="flex mb-3">
                @for($i=1;$i<=5;$i++)
                <span class="text-lg {{ $i<=$t->rating ? 'text-amber-400' : 'text-slate-200' }}">★</span>
                @endfor
                <span class="text-xs text-slate-400 ml-2 mt-1">({{ $t->rating }}/5)</span>
            </div>
            <p class="text-slate-600 text-sm leading-relaxed mb-4 italic">"{{ $t->isi }}"</p>
            <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                <img src="{{ $t->user->avatar ? asset($t->user->avatar) : asset('img/avatar_default.png') }}"
                    class="w-10 h-10 rounded-xl object-cover flex-shrink-0" alt="">
                <div>
                    <a href="/mahasiswa/{{ $t->user->username }}" target="_blank" class="font-bold text-slate-800 text-sm hover:text-blue-600">{{ $t->user->name }}</a>
                    <p class="text-xs text-blue-600 font-medium">{{ $t->posisi_saat_ini ?? '-' }}</p>
                    <p class="text-xs text-slate-400">{{ $t->user->prodi ?? '' }}{{ $t->user->angkatan ? ' · Angkatan '.$t->user->angkatan : '' }}</p>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-2 text-center py-16 bg-white rounded-2xl border border-slate-100">
        <div class="text-5xl mb-3">💬</div>
        <p class="text-slate-500 mb-4">Belum ada testimoni.</p>
        <a href="/admin/testimoni/tambah" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700">Tambah Sekarang</a>
    </div>
    @endforelse
</div>

@if($testimonials->hasPages())
<div class="mt-6">{{ $testimonials->links() }}</div>
@endif
</x-admin-layout>
