<x-admin-layout>
<x-slot name="header">Pesan Kontak Masuk</x-slot>
<div class="bg-white  rounded-2xl shadow-sm border border-slate-100  overflow-hidden">
    <div class="divide-y divide-slate-100 dark:divide-slate-700">
        @forelse($kontaks as $k)
        <div class="flex items-start gap-4 px-6 py-4 {{ !$k->is_read ? 'bg-blue-50 ' : '' }} hover:bg-slate-50  transition-colors">
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-3 mb-1 flex-wrap">
                    <p class="font-semibold text-slate-800  text-sm">{{ $k->name }}</p>
                    <span class="text-xs text-slate-400">{{ $k->email }}</span>
                    @if(!$k->is_read)<span class="w-2 h-2 bg-blue-500 rounded-full"></span>@endif
                </div>
                <p class="text-sm font-medium text-slate-700 ">{{ $k->subject }}</p>
                <p class="text-xs text-slate-400 mt-1 line-clamp-2">{{ $k->message }}</p>
                <p class="text-xs text-slate-400 mt-2">{{ $k->created_at->format('d M Y H:i') }}</p>
            </div>
            <div class="flex gap-2 flex-shrink-0">
                <a href="/admin/kontak/{{ $k->id }}" class="text-xs bg-blue-50  text-blue-600 border border-blue-200 px-3 py-1.5 rounded-lg hover:bg-blue-100 font-medium">Baca</a>
                <form action="/admin/kontak/{{ $k->id }}" method="POST" onsubmit="return confirm('Hapus pesan?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-xs bg-red-50  text-red-600 border border-red-200 px-3 py-1.5 rounded-lg hover:bg-red-100 font-medium">🗑️</button>
                </form>
            </div>
        </div>
        @empty
        <div class="px-6 py-16 text-center text-slate-400"><div class="text-5xl mb-3">📭</div><p>Belum ada pesan masuk.</p></div>
        @endforelse
    </div>
    @if($kontaks->hasPages())
    <div class="px-5 py-4 border-t border-slate-100 ">{{ $kontaks->links() }}</div>
    @endif
</div>
</x-admin-layout>
