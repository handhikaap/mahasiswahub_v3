<x-admin-layout>
<x-slot name="header">Edit Lowongan</x-slot>
<div class="max-w-3xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-gradient-to-r from-amber-50 to-orange-50">
            <h2 class="font-bold text-slate-800">✏️ Edit Lowongan</h2>
            <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">{{ $lowongan->judul }}</p>
        </div>
        <form action="/admin/lowongan/{{ $lowongan->id }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf @method('PATCH')
            @include('admin.lowongan._form', ['lowongan' => $lowongan])
            <div class="flex gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="bg-gradient-to-r from-amber-500 to-orange-500 text-white px-7 py-3 rounded-xl font-semibold text-sm hover:opacity-90 shadow-md">
                    💾 Simpan Perubahan
                </button>
                <a href="/admin/lowongan" class="bg-slate-100 text-slate-600 px-6 py-3 rounded-xl font-semibold text-sm hover:bg-slate-200">Batal</a>
            </div>
        </form>
    </div>
</div>
</x-admin-layout>
