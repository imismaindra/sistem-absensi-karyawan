<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['admin', 'hr', 'karyawan'];

        foreach ($roles as $name) {
            Role::firstOrCreate(
                ['name' => $name],
                ['id' => (string) Str::uuid()]
            );
        }
    }
}
