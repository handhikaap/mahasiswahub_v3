<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Portfolio extends Model {
    protected $fillable = ['user_id','judul','deskripsi','link_github','link_demo','thumbnail','teknologi','urutan'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function getTeknologiArrayAttribute(): array {
        if (!$this->teknologi) return [];
        $decoded = json_decode($this->teknologi, true);
        return is_array($decoded) ? $decoded : explode(',', $this->teknologi);
    }
}
