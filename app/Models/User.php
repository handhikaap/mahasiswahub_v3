<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    protected $fillable = [
        'name','email','password','username','avatar',
        'nim','prodi','kampus','angkatan','status','tempat_magang',
        'linkedin','github','instagram','bio','role'
    ];
    protected $hidden   = ['password','remember_token'];
    protected function casts(): array {
        return ['email_verified_at'=>'datetime','password'=>'hashed'];
    }

    public function posts(): HasMany              { return $this->hasMany(Post::class,'author_id'); }
    public function comments(): HasMany           { return $this->hasMany(Comment::class); }
    public function lowongans(): HasMany          { return $this->hasMany(Lowongan::class); }
    public function testimonial(): HasOne         { return $this->hasOne(Testimonial::class); }
    public function portfolios(): HasMany         { return $this->hasMany(Portfolio::class)->orderBy('urutan'); }
    public function notifications_custom(): HasMany { return $this->hasMany(NotificationCustom::class)->latest(); }
    public function likedPosts(): HasMany         { return $this->hasMany(PostLike::class); }
    public function bookmarkedPosts(): HasMany    { return $this->hasMany(PostBookmark::class); }
    public function events(): HasMany             { return $this->hasMany(Event::class); }

    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function isUser(): bool  { return $this->role === 'user'; }
    public function unreadNotificationsCount(): int {
        return $this->notifications_custom()->where('is_read',false)->count();
    }

    public function scopeFilter(Builder $query, array $filters): void {
        $query->when($filters['search']   ?? false, fn($q,$s) =>
            $q->where(fn($q) => $q->where('name','like',"%$s%")
                ->orWhere('nim','like',"%$s%")
                ->orWhere('prodi','like',"%$s%")
                ->orWhere('kampus','like',"%$s%"))
        );
        $query->when($filters['status']   ?? false, fn($q,$s) => $q->where('status',$s));
        $query->when($filters['angkatan'] ?? false, fn($q,$a) => $q->where('angkatan',$a));
        $query->when($filters['kampus']   ?? false, fn($q,$k) => $q->where('kampus',$k));
        $query->when($filters['role']     ?? false, fn($q,$r) => $q->where('role',$r));
    }

    public function getStatusColorAttribute(): string {
        return match($this->status) {
            'Magang'  => 'bg-amber-100 text-amber-800 border-amber-200',
            'Bekerja' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'Alumni'  => 'bg-purple-100 text-purple-800 border-purple-200',
            default   => 'bg-sky-100 text-sky-800 border-sky-200',
        };
    }
    public function getStatusIconAttribute(): string {
        return match($this->status) {
            'Magang'=>'🏢','Bekerja'=>'💼','Alumni'=>'🎓',default=>'📚'
        };
    }
}
