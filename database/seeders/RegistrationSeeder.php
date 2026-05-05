<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Registration;
use App\Models\User;
use App\Models\Ekstrakurikuler;

class RegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::where('role', 'santri')->get();
        $ekskuls = Ekstrakurikuler::all();
        $levels = ['Pemula', 'Menengah', 'Lanjutan'];
        $statuses = ['menunggu', 'disetujui', 'ditolak'];

        foreach ($users as $user) {
            // Setiap user mendaftar ke 1-3 ekskul secara acak
            $randomEkskuls = $ekskuls->random(rand(1, 3));
            foreach ($randomEkskuls as $ekskul) {
                Registration::create([
                    'user_id' => $user->id,
                    'ekstrakurikuler_id' => $ekskul->id,
                    'level' => $levels[array_rand($levels)],
                    'status' => $statuses[array_rand($statuses)],
                ]);
            }
        }
    }
}
