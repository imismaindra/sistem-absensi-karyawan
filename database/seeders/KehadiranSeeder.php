<?php

namespace Database\Seeders;

use App\Models\Kehadiran;
use App\Models\Karyawan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class KehadiranSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake('id_ID');
        $karyawans = Karyawan::query()->get();
        $statuses = Kehadiran::STATUSES;

        foreach ($karyawans as $karyawan) {
            for ($i = 0; $i < 7; $i += 1) {
                $tanggal = now()->subDays($i)->toDateString();
                $status = $faker->randomElement($statuses);

                $checkIn = null;
                $checkOut = null;

                if ($status === Kehadiran::STATUS_HADIR) {
                    $checkIn = now()->subDays($i)->setTime(8, $faker->numberBetween(0, 30));
                    $checkOut = (clone $checkIn)->setTime(17, $faker->numberBetween(0, 30));
                }

                Kehadiran::create([
                    'id' => (string) Str::uuid(),
                    'karyawan_id' => $karyawan->id,
                    'tanggal' => $tanggal,
                    'check_in_at' => $checkIn,
                    'check_out_at' => $checkOut,
                    'status' => $status,
                    'shift' => $faker->randomElement(['pagi', 'siang', 'malam']),
                    'lokasi' => $faker->randomElement(['Kantor Pusat', 'Cabang A', 'Cabang B']),
                    'device' => $faker->randomElement(['Mobile', 'Web', 'Kiosk']),
                    'keterangan' => $status === Kehadiran::STATUS_HADIR ? null : $faker->sentence(6),
                ]);
            }
        }
    }
}
