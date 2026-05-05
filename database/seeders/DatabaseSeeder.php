<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
 
    public function run(): void
    {
        // Jalankan hanya seeder untuk update user_id pada ekskul_pendaftars
        $this->call(\Database\Seeders\EkskulPendaftarUserIdSeeder::class);
    }
}
