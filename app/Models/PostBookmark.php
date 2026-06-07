<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PostBookmark extends Model {
    protected $table = 'post_bookmarks';
    protected $fillable = ['post_id','user_id'];
    public function post() { return $this->belongsTo(Post::class); }
    public function user() { return $this->belongsTo(User::class); }
}
