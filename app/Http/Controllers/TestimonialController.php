<?php
namespace App\Http\Controllers;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'isi'             => 'required|min:20|max:500',
            'posisi_saat_ini' => 'nullable|max:100',
            'rating'          => 'required|integer|min:1|max:5',
        ]);

        // Cek apakah sudah pernah submit
        $existing = Testimonial::where('user_id', Auth::id())->first();
        if ($existing) {
            return back()->with('testi_error', 'Kamu sudah pernah mengirim testimoni.');
        }

        Testimonial::create([
            'user_id'         => Auth::id(),
            'isi'             => $request->isi,
            'posisi_saat_ini' => $request->posisi_saat_ini,
            'rating'          => $request->rating,
            'is_approved'     => false,
        ]);

        return back()->with('testi_success', 'Testimoni kamu berhasil dikirim dan menunggu persetujuan. Terima kasih!');
    }
}
