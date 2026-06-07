<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Lowongan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminLowonganController extends Controller
{
    public function index()
    {
        $lowongans = Lowongan::with('user')
            ->when(request('search'), fn($q,$s) => $q->where('judul','like',"%$s%")->orWhere('perusahaan','like',"%$s%"))
            ->when(request('tipe'), fn($q,$t) => $q->where('tipe',$t))
            ->when(request('status'), fn($q,$s) => $q->where('is_active', $s === 'aktif'))
            ->latest()->paginate(15)->withQueryString();
        return view('admin.lowongan.index', compact('lowongans'));
    }

    public function create()
    {
        $users = User::where('role','user')->orderBy('name')->get(['id','name','prodi']);
        return view('admin.lowongan.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'       => 'required|min:5|max:200',
            'perusahaan'  => 'required|min:2|max:100',
            'lokasi'      => 'required',
            'tipe'        => 'required|in:Magang,Part-time,Full-time,Remote',
            'deskripsi'   => 'required|min:20',
            'user_id'     => 'required|exists:users,id',
            'deadline'    => 'nullable|date',
            'link_daftar' => 'nullable|url',
            'logo'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
        ]);

        $data = $request->except('logo');
        if ($request->hasFile('logo')) {
            $data['logo'] = 'storage/'.$request->file('logo')->store('logos','public');
        }
        Lowongan::create($data);
        return redirect('/admin/lowongan')->with('success','Lowongan berhasil ditambahkan!');
    }

    public function edit(Lowongan $lowongan)
    {
        $users = User::where('role','user')->orderBy('name')->get(['id','name','prodi']);
        return view('admin.lowongan.edit', compact('lowongan','users'));
    }

    public function update(Request $request, Lowongan $lowongan)
    {
        $request->validate([
            'judul'       => 'required|min:5|max:200',
            'perusahaan'  => 'required|min:2|max:100',
            'lokasi'      => 'required',
            'tipe'        => 'required|in:Magang,Part-time,Full-time,Remote',
            'deskripsi'   => 'required|min:20',
            'user_id'     => 'required|exists:users,id',
            'deadline'    => 'nullable|date',
            'link_daftar' => 'nullable|url',
            'logo'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
        ]);

        $data = $request->except('logo');
        if ($request->hasFile('logo')) {
            if ($lowongan->logo) Storage::disk('public')->delete(str_replace('storage/','',$lowongan->logo));
            $data['logo'] = 'storage/'.$request->file('logo')->store('logos','public');
        }
        $lowongan->update($data);
        return redirect('/admin/lowongan')->with('success','Lowongan berhasil diperbarui!');
    }

    public function toggle(Lowongan $lowongan)
    {
        $lowongan->update(['is_active' => !$lowongan->is_active]);
        return back()->with('success', $lowongan->is_active ? 'Lowongan diaktifkan!' : 'Lowongan ditutup!');
    }

    public function destroy(Lowongan $lowongan)
    {
        if ($lowongan->logo) Storage::disk('public')->delete(str_replace('storage/','',$lowongan->logo));
        $lowongan->delete();
        return back()->with('success','Lowongan berhasil dihapus!');
    }
}
