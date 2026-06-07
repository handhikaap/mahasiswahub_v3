<?php
namespace App\Http\Controllers;
use App\Models\Post;
use App\Models\PostLike;
use App\Models\NotificationCustom;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LikeController extends Controller
{
    public function toggle(Post $post)
    {
        $userId = Auth::id();
        $like   = PostLike::where('post_id',$post->id)->where('user_id',$userId)->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            PostLike::create(['post_id'=>$post->id,'user_id'=>$userId]);
            $liked = true;
            if ($post->author_id !== $userId) {
                NotificationCustom::create([
                    'user_id' => $post->author_id,
                    'type'    => 'like',
                    'title'   => 'Artikel kamu disukai!',
                    'message' => Auth::user()->name.' menyukai artikel "'.Str::limit($post->title,50).'"',
                    'url'     => '/artikel/'.$post->slug,
                ]);
            }
        }

        $count = PostLike::where('post_id',$post->id)->count();

        if (request()->wantsJson() || request()->header('X-Requested-With') === 'XMLHttpRequest') {
            return response()->json(['liked'=>$liked,'count'=>$count]);
        }
        return back();
    }
}
