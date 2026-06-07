<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Http\Request;

class AdminTestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::with('user')
            ->when(request('status'), fn($q,$s) => $s === 'approved'
                ? $q->where('is_approved',true)
                : $q->where('is_approved',false))
            ->latest()->paginate(12)->withQueryString();
        return view('admin.testimonial.index', compact('testimonials'));
    }

    public function create()
    {
        // Admin bisa tambah testimoni untuk user manapun
        $users = User::where('role','user')
            ->whereIn('status',['Alumni','Bekerja'])
            ->orderBy('name')->get();
        return view('admin.testimonial.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'         => 'required|exists:users,id',
            'isi'             => 'required|min:20|max:1000',
            'posisi_saat_ini' => 'nullable|max:150',
            'rating'          => 'required|integer|min:1|max:5',
            'is_approved'     => 'boolean',
        ]);

        // Cek apakah user sudah punya testimoni
        if (Testimonial::where('user_id', $request->user_id)->exists()) {
            return back()->with('error','User ini sudah memiliki testimoni. Hapus yang lama dulu.')->withInput();
        }

        Testimonial::create([
            'user_id'         => $request->user_id,
            'isi'             => $request->isi,
            'posisi_saat_ini' => $request->posisi_saat_ini,
            'rating'          => $request->rating,
            'is_approved'     => $request->boolean('is_approved'),
        ]);

        return redirect('/admin/testimoni')->with('success','Testimoni berhasil ditambahkan!');
    }

    public function edit(Testimonial $testimonial)
    {
        $users = User::where('role','user')->orderBy('name')->get();
        return view('admin.testimonial.edit', compact('testimonial','users'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $request->validate([
            'user_id'         => 'required|exists:users,id',
            'isi'             => 'required|min:20|max:1000',
            'posisi_saat_ini' => 'nullable|max:150',
            'rating'          => 'required|integer|min:1|max:5',
        ]);

        $testimonial->update([
            'user_id'         => $request->user_id,
            'isi'             => $request->isi,
            'posisi_saat_ini' => $request->posisi_saat_ini,
            'rating'          => $request->rating,
            'is_approved'     => $request->boolean('is_approved'),
        ]);

        return redirect('/admin/testimoni')->with('success','Testimoni berhasil diperbarui!');
    }

    public function approve(Testimonial $testimonial)
    {
        $testimonial->update(['is_approved' => !$testimonial->is_approved]);
        return back()->with('success', $testimonial->is_approved ? 'Testimoni disetujui!' : 'Testimoni disembunyikan!');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return back()->with('success','Testimoni berhasil dihapus!');
    }
}
