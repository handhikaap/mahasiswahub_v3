<x-admin-layout>
<x-slot name="header">Tambah Testimoni</x-slot>
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-gradient-to-r from-blue-50 to-cyan-50">
            <h2 class="font-bold text-slate-800">➕ Tambah Testimoni Baru</h2>
            <p class="text-xs text-slate-500 mt-0.5">Tambahkan testimoni dari alumni atau mahasiswa yang sudah bekerja</p>
        </div>
        <form action="/admin/testimoni" method="POST" class="p-6 space-y-5">
            @csrf
            @include('admin.testimonial._form')
            <div class="flex gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="bg-gradient-to-r from-blue-600 to-cyan-600 text-white px-7 py-3 rounded-xl font-semibold text-sm hover:opacity-90 shadow-md">
                    💬 Simpan Testimoni
                </button>
                <a href="/admin/testimoni" class="bg-slate-100 text-slate-600 px-6 py-3 rounded-xl font-semibold text-sm hover:bg-slate-200">Batal</a>
            </div>
        </form>
    </div>
</div>
</x-admin-layout>
