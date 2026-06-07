<?php
namespace App\Http\Controllers;
use App\Models\Comment;
use App\Models\NotificationCustom;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $request->validate(['body'=>'required|min:3|max:1000']);
        $comment = Comment::create([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
            'body'    => $request->body,
        ]);

        // Notif ke penulis artikel
        if ($post->author_id !== Auth::id()) {
            NotificationCustom::create([
                'user_id' => $post->author_id,
                'type'    => 'comment',
                'title'   => 'Komentar baru di artikelmu!',
                'message' => Auth::user()->name . ' berkomentar: "' . \Illuminate\Support\Str::limit($request->body,60) . '"',
                'url'     => '/artikel/' . $post->slug,
            ]);
        }

        return back()->with('comment_success','Komentar berhasil ditambahkan!');
    }

    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== Auth::id() && !Auth::user()->isAdmin()) abort(403);
        $comment->delete();
        return back()->with('comment_success','Komentar dihapus.');
    }
}
