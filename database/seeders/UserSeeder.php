<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN
        User::factory()->create([
            'name'     => 'Admin MahasiswaHub',
            'username' => 'admin',
            'email'    => 'admin@mahasiswahub.id',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'nim'      => null,
            'prodi'    => 'Teknik Informatika',
            'kampus'   => 'Universitas Teknologi Indonesia',
            'angkatan' => null,
            'status'   => 'Bekerja',
            'bio'      => 'Administrator MahasiswaHub.',
        ]);

        // Sample mahasiswa
        User::factory()->create([
            'name'          => 'Handhika Adhitya',
            'username'      => 'handhika.adhitya',
            'email'         => 'handhika@student.ac.id',
            'password'      => Hash::make('password'),
            'role'          => 'user',
            'nim'           => '20210001',
            'prodi'         => 'Teknik Informatika',
            'kampus'        => 'Universitas Teknologi Indonesia',
            'angkatan'      => '2021',
            'status'        => 'Magang',
            'tempat_magang' => 'PT Telkom Indonesia',
            'linkedin'      => 'https://linkedin.com/in/handhika',
            'github'        => 'https://github.com/handhika',
            'phone'         => '08123456789',
            'bio'           => 'Mahasiswa Teknik Informatika yang passionate di bidang web development dan AI.',
        ]);

        User::factory()->create([
            'name'     => 'Wheny Ramadhany',
            'username' => 'wheny.ramadhany',
            'email'    => 'wheny@student.ac.id',
            'password' => Hash::make('password'),
            'role'     => 'user',
            'nim'      => '20220015',
            'prodi'    => 'Sistem Informasi',
            'kampus'   => 'Institut Bisnis dan Teknologi',
            'angkatan' => '2022',
            'status'   => 'Aktif',
            'phone'    => '08987654321',
            'bio'      => 'Mahasiswa Sistem Informasi, suka UI/UX design dan data analytics.',
        ]);

        User::factory(10)->create(['role' => 'user']);
    }
}
