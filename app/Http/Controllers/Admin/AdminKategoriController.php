<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Categori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminKategoriController extends Controller
{
    public function index()
    {
        $kategoris = Categori::withCount('posts')->latest()->get();
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|min:3|max:100|unique:categoris,name',
            'color' => 'required',
        ]);
        Categori::create([
            'name'  => $request->name,
            'slug'  => Str::slug($request->name),
            'color' => $request->color,
        ]);
        return back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, Categori $kategori)
    {
        $request->validate([
            'name'  => 'required|min:3|max:100|unique:categoris,name,'.$kategori->id,
            'color' => 'required',
        ]);
        $kategori->update([
            'name'  => $request->name,
            'slug'  => Str::slug($request->name),
            'color' => $request->color,
        ]);
        return back()->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(Categori $kategori)
    {
        if ($kategori->posts()->count() > 0) {
            return back()->with('error', 'Tidak bisa hapus kategori yang masih memiliki artikel ('.$kategori->posts()->count().' artikel).');
        }
        $kategori->delete();
        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}
