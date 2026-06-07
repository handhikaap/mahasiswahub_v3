<?php

namespace Database\Seeders;

use App\Models\Categori;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        Post::factory(30)->recycle([User::all(), Categori::all()])->create();
    }
}
