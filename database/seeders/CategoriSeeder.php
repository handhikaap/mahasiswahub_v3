<?php
namespace Database\Seeders;
use App\Models\Categori;
use Illuminate\Database\Seeder;

class CategoriSeeder extends Seeder
{
    public function run(): void
    {
        $topics = [
            ['name'=>'Pengalaman Magang',       'slug'=>'pengalaman-magang',        'color'=>'bg-amber-100 text-amber-700'],
            ['name'=>'Tips Kuliah',              'slug'=>'tips-kuliah',               'color'=>'bg-blue-100 text-blue-700'],
            ['name'=>'Teknologi & Programming',  'slug'=>'teknologi-programming',     'color'=>'bg-violet-100 text-violet-700'],
            ['name'=>'Dunia Kerja',              'slug'=>'dunia-kerja',               'color'=>'bg-emerald-100 text-emerald-700'],
            ['name'=>'Skripsi & Akademik',       'slug'=>'skripsi-akademik',          'color'=>'bg-rose-100 text-rose-700'],
            ['name'=>'Beasiswa & Lomba',         'slug'=>'beasiswa-lomba',            'color'=>'bg-yellow-100 text-yellow-700'],
            ['name'=>'Karir & Networking',       'slug'=>'karir-networking',          'color'=>'bg-cyan-100 text-cyan-700'],
        ];
        foreach ($topics as $t) Categori::create($t);
    }
}
