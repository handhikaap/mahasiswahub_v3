<?php
namespace Database\Factories;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $statuses  = ['Aktif','Magang','Bekerja','Alumni'];
        $prodis    = ['Teknik Informatika','Sistem Informasi','Manajemen Informatika','Teknik Komputer'];
        $kampuses  = ['Universitas Teknologi Indonesia','Institut Bisnis dan Teknologi','Universitas Nusantara','STMIK Digital'];
        $angkatans = ['2020','2021','2022','2023','2024'];
        $status    = $this->faker->randomElement($statuses);
        $angkatan  = $this->faker->randomElement($angkatans);

        return [
            'name'           => $this->faker->name(),
            'username'       => $this->faker->unique()->userName(),
            'email'          => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'       => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'nim'            => $angkatan.$this->faker->numerify('####'),
            'prodi'          => $this->faker->randomElement($prodis),
            'kampus'         => $this->faker->randomElement($kampuses),
            'angkatan'       => $angkatan,
            'status'         => $status,
            'tempat_magang'  => $status==='Magang' ? $this->faker->company() : null,
            'phone'          => '08'.$this->faker->numerify('#########'),
            'bio'            => $this->faker->sentence(15),
            'role'           => 'user',
        ];
    }

    public function unverified(): static {
        return $this->state(fn($a) => ['email_verified_at'=>null]);
    }
}
