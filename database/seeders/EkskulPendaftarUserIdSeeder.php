<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class EkskulPendaftarUserIdSeeder extends Seeder
{
    public function run()
    {
        // Ambil semua pendaftar yang user_id-nya null
        $pendaftarTanpaUser = DB::table('ekskul_pendaftars')->whereNull('user_id')->get();

        foreach ($pendaftarTanpaUser as $pendaftar) {
            // Cari user berdasarkan nama dan kelas
            $user = User::where('name', $pendaftar->name)
                ->where('kelas', $pendaftar->kelas)
                ->first();
            if ($user) {
                DB::table('ekskul_pendaftars')
                    ->where('id', $pendaftar->id)
                    ->update(['user_id' => $user->id]);
            }
        }
    }
}
