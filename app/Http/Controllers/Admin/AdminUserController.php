<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::withCount(['posts','portfolios'])
            ->filter(request(['search','status','angkatan','role']))
            ->latest()->paginate(15)->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['posts','portfolios','testimonial']);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'      => 'required|max:255',
            'email'     => 'required|email|unique:users,email,'.$user->id,
            'username'  => 'required|max:50|unique:users,username,'.$user->id,
            'role'      => 'required|in:admin,user',
            'status'    => 'nullable|in:Aktif,Magang,Bekerja,Alumni',
            'prodi'     => 'nullable|max:100',
            'kampus'    => 'nullable|max:150',
            'angkatan'  => 'nullable|max:10',
        ]);

        $data = $request->except('password');
        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        return redirect('/admin/users')->with('success','Data user berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        if ($user->isAdmin() && User::where('role','admin')->count() <= 1) {
            return back()->with('error','Tidak bisa menghapus satu-satunya admin!');
        }
        $user->delete();
        return back()->with('success','User berhasil dihapus!');
    }

    public function toggleRole(User $user)
    {
        $user->update(['role' => $user->isAdmin() ? 'user' : 'admin']);
        return back()->with('success','Role user berhasil diubah!');
    }
}
