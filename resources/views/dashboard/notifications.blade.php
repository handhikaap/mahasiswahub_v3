<x-app-layout>
<x-slot name="header">Notifikasi</x-slot>

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-800">🔔 Semua Notifikasi</h3>
            <span class="text-xs text-slate-400">{{ $notifications->total() }} notifikasi</span>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($notifications as $n)
            <a href="/notifikasi/{{ $n->id }}/baca"
                class="flex items-start gap-4 px-6 py-4 hover:bg-slate-50 transition-colors {{ !$n->is_read ? 'bg-blue-50' : '' }}">
                <div class="w-10 h-10 rounded-2xl flex items-center justify-center flex-shrink-0 text-xl
                    {{ $n->type==='comment' ? 'bg-blue-100' : ($n->type==='like' ? 'bg-red-100' : 'bg-emerald-100') }}">
                    {{ $n->type==='comment' ? '💬' : ($n->type==='like' ? '❤️' : '🔔') }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-slate-800 text-sm">{{ $n->title }}</p>
                    <p class="text-sm text-slate-500 mt-0.5 line-clamp-2">{{ $n->message }}</p>
                    <p class="text-xs text-slate-400 mt-1">{{ $n->created_at->diffForHumans() }}</p>
                </div>
                @if(!$n->is_read)
                <span class="w-2.5 h-2.5 bg-blue-500 rounded-full flex-shrink-0 mt-1.5"></span>
                @endif
            </a>
            @empty
            <div class="px-6 py-20 text-center">
                <div class="text-5xl mb-3">🔔</div>
                <p class="text-slate-500 font-medium">Belum ada notifikasi</p>
                <p class="text-slate-400 text-sm mt-1">Notifikasi akan muncul ketika ada yang menyukai atau mengomentari artikelmu.</p>
            </div>
            @endforelse
        </div>
        @if($notifications->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">{{ $notifications->links() }}</div>
        @endif
    </div>
</div>
</x-app-layout>
