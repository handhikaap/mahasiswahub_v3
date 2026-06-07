<?php
namespace App\Http\Controllers;
use App\Models\Lowongan;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q','');
        if (strlen($q) < 2) {
            return view('search', ['q'=>$q,'posts'=>collect(),'users'=>collect(),'lowongans'=>collect()]);
        }

        $posts = Post::with('images')->withCount('likes')
            ->where('title','like',"%$q%")
            ->orWhereHas('categori', fn($x) => $x->where('name','like',"%$q%"))
            ->latest()->take(8)->get();

        $users = User::where('role','user')
            ->where(fn($x) => $x->where('name','like',"%$q%")
                ->orWhere('prodi','like',"%$q%")
                ->orWhere('kampus','like',"%$q%"))
            ->take(6)->get();

        $lowongans = Lowongan::with('user')
            ->where('is_active',true)
            ->where(fn($x) => $x->where('judul','like',"%$q%")
                ->orWhere('perusahaan','like',"%$q%"))
            ->take(5)->get();

        return view('search', compact('q','posts','users','lowongans'));
    }

    public function autocomplete(Request $request)
    {
        $q = $request->get('q','');
        if (strlen($q) < 2) return response()->json([]);

        $posts = Post::where('title','like',"%$q%")->take(4)->get(['id','title','slug']);
        $users = User::where('role','user')->where('name','like',"%$q%")->take(3)->get(['id','name','username','avatar']);

        return response()->json([
            'posts' => $posts->map(fn($p) => ['title'=>$p->title,'url'=>'/artikel/'.$p->slug,'type'=>'artikel']),
            'users' => $users->map(fn($u) => ['title'=>$u->name,'url'=>'/mahasiswa/'.$u->username,'type'=>'mahasiswa','avatar'=>$u->avatar ? asset($u->avatar) : asset('img/avatar_default.png')]),
        ]);
    }
}
