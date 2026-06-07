<?php
namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\PostBookmark;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function toggle(Post $post)
    {
        $userId = Auth::id();
        $bm = PostBookmark::where('post_id',$post->id)->where('user_id',$userId)->first();

        if ($bm) { $bm->delete(); $saved = false; }
        else { PostBookmark::create(['post_id'=>$post->id,'user_id'=>$userId]); $saved = true; }

        if (request()->wantsJson() || request()->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json(['saved' => $saved]);
        }
        return back()->with('success', $saved ? 'Artikel disimpan!' : 'Bookmark dihapus.');
    }

    public function index()
    {
        $posts = Post::with(['images','categori','author'])
            ->withCount('likes')
            ->whereHas('bookmarks', fn($q) => $q->where('user_id', Auth::id()))
            ->latest()->paginate(9);
        return view('dashboard.bookmarks', compact('posts'));
    }
}
