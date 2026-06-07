<?php
namespace App\Http\Controllers;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PortfolioController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'judul'       => 'required|min:3|max:200',
            'deskripsi'   => 'nullable|max:500',
            'link_github' => 'nullable|url|max:255',
            'link_demo'   => 'nullable|url|max:255',
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'teknologi'   => 'nullable|string|max:300',
        ]);

        $data = $request->only(['judul','deskripsi','link_github','link_demo','teknologi']);
        $data['user_id'] = Auth::id();
        $data['urutan']  = Auth::user()->portfolios()->count();

        // Teknologi simpan sebagai JSON array
        if ($request->filled('teknologi')) {
            $techs = array_map('trim', explode(',', $request->teknologi));
            $data['teknologi'] = json_encode(array_filter($techs));
        }

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = 'storage/' . $request->file('thumbnail')->store('portfolios','public');
        }

        Portfolio::create($data);
        return back()->with('portfolio_success','Portfolio berhasil ditambahkan!');
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        if ($portfolio->user_id !== Auth::id()) abort(403);

        $request->validate([
            'judul'       => 'required|min:3|max:200',
            'deskripsi'   => 'nullable|max:500',
            'link_github' => 'nullable|url|max:255',
            'link_demo'   => 'nullable|url|max:255',
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'teknologi'   => 'nullable|string|max:300',
        ]);

        $data = $request->only(['judul','deskripsi','link_github','link_demo']);

        if ($request->filled('teknologi')) {
            $techs = array_map('trim', explode(',', $request->teknologi));
            $data['teknologi'] = json_encode(array_filter($techs));
        }

        if ($request->hasFile('thumbnail')) {
            if ($portfolio->thumbnail) Storage::disk('public')->delete(str_replace('storage/','',$portfolio->thumbnail));
            $data['thumbnail'] = 'storage/' . $request->file('thumbnail')->store('portfolios','public');
        }

        $portfolio->update($data);
        return back()->with('portfolio_success','Portfolio berhasil diperbarui!');
    }

    public function destroy(Portfolio $portfolio)
    {
        if ($portfolio->user_id !== Auth::id()) abort(403);
        if ($portfolio->thumbnail) Storage::disk('public')->delete(str_replace('storage/','',$portfolio->thumbnail));
        $portfolio->delete();
        return back()->with('portfolio_success','Portfolio dihapus.');
    }
}
