<x-admin-layout>
<x-slot name="header">Detail Pesan Kontak</x-slot>
<div class="max-w-2xl">
    <div class="bg-white  rounded-2xl shadow-sm border border-slate-100  p-8">
        <div class="flex items-start justify-between mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-800 ">{{ $contact->subject }}</h2>
                <p class="text-slate-500 text-sm mt-1">Dari: <strong>{{ $contact->name }}</strong> ({{ $contact->email }})</p>
                <p class="text-xs text-slate-400 mt-1">{{ $contact->created_at->format('d F Y, H:i') }}</p>
            </div>
            <span class="text-xs px-2.5 py-1 rounded-full {{ $contact->is_read ? 'bg-slate-100 text-slate-500' : 'bg-blue-100 text-blue-700' }}">
                {{ $contact->is_read ? 'Sudah Dibaca' : 'Belum Dibaca' }}
            </span>
        </div>
        <div class="bg-slate-50  rounded-xl p-5 mb-6">
            <p class="text-slate-700  leading-relaxed text-sm">{{ $contact->message }}</p>
        </div>
        <div class="flex gap-3">
            <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject }}"
                class="bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700 transition-colors">
                📧 Balas via Email
            </a>
            <a href="/admin/kontak" class="bg-slate-100  text-slate-600  px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-slate-200">← Kembali</a>
            <form action="/admin/kontak/{{ $contact->id }}" method="POST" onsubmit="return confirm('Hapus pesan?')" class="ml-auto">
                @csrf @method('DELETE')
                <button type="submit" class="bg-red-50  text-red-600 border border-red-200 px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-red-100">🗑️ Hapus</button>
            </form>
        </div>
    </div>
</div>
</x-admin-layout>
