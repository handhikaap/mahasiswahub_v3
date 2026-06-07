<?php
namespace Database\Seeders;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['isi'=>'MahasiswaHub benar-benar membantu saya menemukan lowongan magang pertama. Komunitas di sini sangat supportif dan informatif!', 'posisi'=>'Frontend Developer di Tokopedia', 'rating'=>5],
            ['isi'=>'Platform terbaik untuk mahasiswa informatika! Saya bisa berbagi pengalaman magang dan mendapat banyak insight dari senior.', 'posisi'=>'Data Analyst di Gojek', 'rating'=>5],
            ['isi'=>'Berkat artikel-artikel di MahasiswaHub, saya lebih siap menghadapi interview kerja. Sangat merekomendasikan!', 'posisi'=>'Backend Engineer di Shopee', 'rating'=>5],
            ['isi'=>'Direktori mahasiswa di sini sangat membantu networking. Sekarang saya punya koneksi dari berbagai angkatan!', 'posisi'=>'UI/UX Designer di Grab', 'rating'=>5],
        ];

        $users = User::where('status', 'Alumni')->orWhere('status', 'Bekerja')->take(4)->get();

        foreach ($data as $i => $d) {
            if ($users->has($i)) {
                Testimonial::create([
                    'user_id'         => $users[$i]->id,
                    'isi'             => $d['isi'],
                    'posisi_saat_ini' => $d['posisi'],
                    'rating'          => $d['rating'],
                    'is_approved'     => true,
                ]);
            }
        }
    }
}
