<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Categori;
use App\Models\Post;

class AdminPostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['author','categori','images'])
            ->withCount(['likes','comments'])
            ->when(request('search'), fn($q,$s) => $q->where('title','like',"%$s%"))
            ->when(request('categori'), fn($q,$c) => $q->whereHas('categori',fn($q)=>$q->where('slug',$c)))
            ->latest()->paginate(15)->withQueryString();
        $kategoris = Categori::all();
        return view('admin.posts.index', compact('posts','kategoris'));
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return back()->with('success','Artikel berhasil dihapus!');
    }
}
