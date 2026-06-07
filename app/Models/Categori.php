<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categori extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'categori_id');
    }
}
