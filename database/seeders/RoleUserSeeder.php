<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        $roles = Role::query()->pluck('id', 'name');

        $admin = User::query()->where('email', 'admin@example.com')->first();
        $hr = User::query()->where('email', 'hr@example.com')->first();

        $now = now();
        $rows = [];

        if ($admin && isset($roles['admin'])) {
            $rows[] = [
                'role_id' => $roles['admin'],
                'user_id' => $admin->id,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($hr && isset($roles['hr'])) {
            $rows[] = [
                'role_id' => $roles['hr'],
                'user_id' => $hr->id,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if (isset($roles['karyawan'])) {
            $others = User::query()
                ->whereNotIn('email', ['admin@example.com', 'hr@example.com'])
                ->get();

            foreach ($others as $user) {
                $rows[] = [
                    'role_id' => $roles['karyawan'],
                    'user_id' => $user->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        if ($rows !== []) {
            DB::table('role_user')->upsert($rows, ['role_id', 'user_id'], []);
        }
    }
}
