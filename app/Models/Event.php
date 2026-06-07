<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id','judul','deskripsi','lokasi','tipe','penyelenggara',
        'poster','link_daftar','tanggal_mulai','tanggal_selesai','is_published'
    ];
    protected $casts = [
        'tanggal_mulai'   => 'datetime',
        'tanggal_selesai' => 'datetime',
        'is_published'    => 'boolean',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function getTipeBadgeAttribute(): string {
        return match($this->tipe) {
            'Seminar'  => 'bg-blue-100 text-blue-700 border-blue-200',
            'Webinar'  => 'bg-cyan-100 text-cyan-700 border-cyan-200',
            'Lomba'    => 'bg-amber-100 text-amber-700 border-amber-200',
            'Workshop' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
            'Pameran'  => 'bg-purple-100 text-purple-700 border-purple-200',
            default    => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    public function getTipeIconAttribute(): string {
        return match($this->tipe) {
            'Seminar'  => '🎤',
            'Webinar'  => '💻',
            'Lomba'    => '🏆',
            'Workshop' => '🛠️',
            'Pameran'  => '🎨',
            default    => '📅',
        };
    }

    public function isUpcoming(): bool {
        return $this->tanggal_mulai->isFuture();
    }

    public function isPast(): bool {
        return $this->tanggal_mulai->isPast();
    }
}
