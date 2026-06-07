<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lowongan extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id','judul','perusahaan','logo','lokasi','tipe',
        'prodi','deskripsi','persyaratan','link_daftar','deadline','is_active'
    ];
    protected $casts = ['deadline' => 'date', 'is_active' => 'boolean'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function getTipeBadgeAttribute(): string {
        return match($this->tipe) {
            'Magang'     => 'bg-amber-100 text-amber-800 border-amber-200',
            'Full-time'  => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'Part-time'  => 'bg-blue-100 text-blue-800 border-blue-200',
            'Remote'     => 'bg-purple-100 text-purple-800 border-purple-200',
            default      => 'bg-slate-100 text-slate-800 border-slate-200',
        };
    }
}
