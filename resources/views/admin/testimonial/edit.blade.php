<x-admin-layout>
<x-slot name="header">Edit Testimoni</x-slot>
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-gradient-to-r from-amber-50 to-orange-50">
            <h2 class="font-bold text-slate-800">✏️ Edit Testimoni</h2>
            <p class="text-xs text-slate-500 mt-0.5">Dari: {{ $testimonial->user->name }}</p>
        </div>
        <form action="/admin/testimoni/{{ $testimonial->id }}" method="POST" class="p-6 space-y-5">
            @csrf @method('PATCH')
            @include('admin.testimonial._form', ['testimonial' => $testimonial])
            <div class="flex gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="bg-gradient-to-r from-amber-500 to-orange-500 text-white px-7 py-3 rounded-xl font-semibold text-sm hover:opacity-90 shadow-md">
                    💾 Simpan Perubahan
                </button>
                <a href="/admin/testimoni" class="bg-slate-100 text-slate-600 px-6 py-3 rounded-xl font-semibold text-sm hover:bg-slate-200">Batal</a>
            </div>
        </form>
    </div>
</div>
</x-admin-layout>
