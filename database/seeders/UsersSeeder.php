<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UsersSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Admin', 'email' => 'admin@example.com'],
            ['name' => 'HR', 'email' => 'hr@example.com'],
        ];

        foreach ($users as $user) {
            User::firstOrCreate(
                ['email' => $user['email']],
                [
                    'id' => (string) Str::uuid(),
                    'name' => $user['name'],
                    'password' => Hash::make('password'),
                ]
            );
        }

        $faker = fake('id_ID');

        for ($i = 0; $i < 8; $i += 1) {
            User::create([
                'id' => (string) Str::uuid(),
                'name' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'password' => Hash::make('password'),
            ]);
        }
    }
}
