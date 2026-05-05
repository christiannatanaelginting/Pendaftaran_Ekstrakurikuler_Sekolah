<?php

namespace Database\Seeders;

<<<<<<< HEAD
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $this->call([
            WisataSeeder::class,
        ]);
=======
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
 
    public function run(): void
    {
        // Jalankan hanya seeder untuk update user_id pada ekskul_pendaftars
        $this->call(\Database\Seeders\EkskulPendaftarUserIdSeeder::class);
>>>>>>> e31cd34d6f0d542d08967ee8e9143ea2d9a2852a
    }
}
