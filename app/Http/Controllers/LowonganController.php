<?php
namespace App\Http\Controllers;
use App\Models\Lowongan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LowonganController extends Controller
{
    public function index()
    {
        $lowongans = Lowongan::with('user')  // eager load user
            ->where('is_active', true)
            ->when(request('search'), fn($q,$s) => $q->where('judul','like',"%$s%")->orWhere('perusahaan','like',"%$s%"))
            ->when(request('tipe'), fn($q,$t) => $q->where('tipe', $t))
            ->latest()->paginate(9)->withQueryString();
        return view('lowongan.index', compact('lowongans'));
    }

    public function show(Lowongan $lowongan)
    {
        $lowongan->load('user');  // eager load
        return view('lowongan.show', compact('lowongan'));
    }

    public function create()
    {
        return view('lowongan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'       => 'required|min:5|max:200',
            'perusahaan'  => 'required|min:2|max:100',
            'lokasi'      => 'required',
            'tipe'        => 'required|in:Magang,Part-time,Full-time,Remote',
            'deskripsi'   => 'required|min:20',
            'deadline'    => 'nullable|date',
            'link_daftar' => 'nullable|url',
            'logo'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:1024',
        ]);

        $data = $request->except('logo');
        $data['user_id'] = Auth::id();

        if ($request->hasFile('logo')) {
            $data['logo'] = 'storage/' . $request->file('logo')->store('logos','public');
        }

        Lowongan::create($data);
        return redirect('/lowongan')->with('success', 'Lowongan berhasil dipublikasikan!');
    }

    public function destroy(Lowongan $lowongan)
    {
        if ($lowongan->user_id !== Auth::id()) abort(403);
        $lowongan->update(['is_active' => false]);
        return back()->with('success', 'Lowongan berhasil ditutup.');
    }
}
