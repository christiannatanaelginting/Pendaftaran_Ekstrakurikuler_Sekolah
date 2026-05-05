<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\EkskulPendaftar;
use Carbon\Carbon;

class NonaktifkanPendaftarEkskulPeriode extends Command
{
    protected $signature = 'ekskul:nonaktifkan-semester {semester} {tahun_ajaran}';
    protected $description = 'Otomatis nonaktifkan semua pendaftar ekskul pada semester & tahun ajaran tertentu';

    public function handle()
    {
        $semester = $this->argument('semester');
        $tahunAjaran = $this->argument('tahun_ajaran');
        $now = Carbon::now();

        $count = EkskulPendaftar::where('semester', $semester)
            ->where('tahun_ajaran', $tahunAjaran)
            ->where('status', 'aktif')
            ->update([
                'status' => 'nonaktif',
                'tanggal_nonaktif' => $now,
            ]);

        $this->info("$count pendaftar ekskul semester $semester $tahunAjaran berhasil dinonaktifkan.");
    }
}
