<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Auth;

class Post extends Model
{
    use HasFactory;
    protected $with = ['author','categori'];
    protected $fillable = ['title','slug','author_id','categori_id','body','cover_image','views'];

    public function author(): BelongsTo       { return $this->belongsTo(User::class,'author_id'); }
    public function categori(): BelongsTo     { return $this->belongsTo(Categori::class,'categori_id'); }
    public function images(): HasMany         { return $this->hasMany(PostImage::class)->orderBy('order'); }
    public function comments(): HasMany       { return $this->hasMany(Comment::class)->latest(); }
    public function likes(): HasMany          { return $this->hasMany(PostLike::class); }
    public function bookmarks(): HasMany      { return $this->hasMany(PostBookmark::class); }
    public function tags(): BelongsToMany    { return $this->belongsToMany(Tag::class,'post_tag'); }

    public function isLikedBy(?int $userId): bool {
        if (!$userId) return false;
        return $this->likes()->where('user_id',$userId)->exists();
    }
    public function isBookmarkedBy(?int $userId): bool {
        if (!$userId) return false;
        return $this->bookmarks()->where('user_id',$userId)->exists();
    }
    public function getLikesCountAttribute(): int { return $this->likes()->count(); }

    public function scopeFilter(Builder $query, array $filters): void {
        $query->when($filters['search'] ?? false, fn($q,$s) => $q->where('title','like',"%$s%"));
        $query->when($filters['categori'] ?? false, fn($q,$c) =>
            $q->whereHas('categori',fn($q)=>$q->where('slug',$c)));
        $query->when($filters['author'] ?? false, fn($q,$a) =>
            $q->whereHas('author',fn($q)=>$q->where('username',$a)));
        $query->when($filters['tag'] ?? false, fn($q,$t) =>
            $q->whereHas('tags',fn($q)=>$q->where('slug',$t)));
    }
}
