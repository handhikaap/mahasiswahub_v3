<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Categori;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    public function definition(): array
    {
        $titles = [
            'Pengalaman Magang di Perusahaan Teknologi Terkemuka',
            'Tips Sukses Mencari Kerja Setelah Lulus Kuliah',
            'Cara Membuat CV yang Menarik untuk Fresh Graduate',
            'Pentingnya Networking bagi Mahasiswa Informatika',
            'Belajar Machine Learning dari Nol',
            'Panduan Lengkap Web Development untuk Pemula',
            'Pengalaman Ikut Hackathon Nasional',
            'Tips Produktif Selama Kuliah Online',
            'Persiapan Skripsi yang Efektif dan Efisien',
            'Membangun Portfolio yang Memukau Recruiter',
            'Belajar Laravel dari Nol hingga Mahir',
            'React.js untuk Mahasiswa: Panduan Pemula',
            'Cara Kerja di Startup Teknologi Indonesia',
            'Pengalaman Pertama Internship di Google',
            'Memanfaatkan LinkedIn untuk Karir Mahasiswa',
        ];
        $title = $this->faker->randomElement($titles) . ' - ' . $this->faker->words(2, true);
        return [
            'title'      => $title,
            'slug'       => Str::slug($title) . '-' . Str::random(4),
            'body'       => '<p>' . implode('</p><p>', $this->faker->paragraphs(5)) . '</p>',
            'author_id'  => User::factory(),
            'categori_id'=> Categori::factory(),
        ];
    }
}
