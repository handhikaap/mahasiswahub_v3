<x-admin-layout>
<x-slot name="header">Edit User: {{ $user->name }}</x-slot>
<div class="max-w-2xl">
    <div class="bg-white  rounded-2xl shadow-sm border border-slate-100  p-8">
        <form action="/admin/users/{{ $user->id }}" method="POST" class="space-y-5">
            @csrf @method('PATCH')
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Nama *</label>
                    <input type="text" name="name" value="{{ old('name',$user->name) }}" required class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Username *</label>
                    <input type="text" name="username" value="{{ old('username',$user->username) }}" required class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Email *</label>
                    <input type="email" name="email" value="{{ old('email',$user->email) }}" required class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">NIM</label>
                    <input type="text" name="nim" value="{{ old('nim',$user->nim) }}" class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Angkatan</label>
                    <select name="angkatan" class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white ">
                        <option value="">-- Pilih --</option>
                        @foreach(['2019','2020','2021','2022','2023','2024'] as $t)
                        <option value="{{ $t }}" @selected(old('angkatan',$user->angkatan)===$t)>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Program Studi</label>
                    <input type="text" name="prodi" value="{{ old('prodi',$user->prodi) }}" class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Kampus</label>
                    <input type="text" name="kampus" value="{{ old('kampus',$user->kampus) }}" class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Status</label>
                    <select name="status" class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white ">
                        @foreach(['Aktif','Magang','Bekerja','Alumni'] as $s)
                        <option value="{{ $s }}" @selected(old('status',$user->status)===$s)>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Role</label>
                    <select name="role" class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white ">
                        <option value="user" @selected(old('role',$user->role)==='user')>👤 User</option>
                        <option value="admin" @selected(old('role',$user->role)==='admin')>🛡️ Admin</option>
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-semibold text-slate-600  mb-1.5 uppercase tracking-wide">Password Baru <span class="text-slate-400 font-normal normal-case">(kosongkan jika tidak diubah)</span></label>
                    <input type="password" name="password" class="w-full border border-slate-200    rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-blue-600 text-white px-7 py-3 rounded-xl font-semibold text-sm hover:bg-blue-700">💾 Simpan Perubahan</button>
                <a href="/admin/users" class="bg-slate-100  text-slate-600  px-6 py-3 rounded-xl font-semibold text-sm hover:bg-slate-200">Batal</a>
            </div>
        </form>
    </div>
</div>
</x-admin-layout>
