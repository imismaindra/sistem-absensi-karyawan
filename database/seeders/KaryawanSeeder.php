<?php

namespace Database\Seeders;

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KaryawanSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake('id_ID');

        $users = User::query()
            ->whereDoesntHave('karyawan')
            ->get();

        foreach ($users as $user) {
            Karyawan::create([
                'id' => (string) Str::uuid(),
                'user_id' => $user->id,
                'nama' => $user->name,
                'alamat' => $faker->address(),
                'telepon' => $faker->unique()->phoneNumber(),
                'email' => $user->email,
                'jabatan' => $faker->jobTitle(),
            ]);
        }
    }
}
