<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\EkskulPendaftar;
use Carbon\Carbon;

class IsiOtomatisEkskulPendaftarLama extends Command
{
    protected $signature = 'ekskul:isi-otomatis-lama {semester} {tahun_ajaran}';
    protected $description = 'Mengisi otomatis semester, tahun ajaran, dan tanggal daftar pada data ekskul_pendaftars lama yang masih kosong';

    public function handle()
    {
        $semester = $this->argument('semester');
        $tahunAjaran = $this->argument('tahun_ajaran');
        $now = Carbon::now();

        $count = EkskulPendaftar::whereNull('semester')
            ->orWhereNull('tahun_ajaran')
            ->orWhereNull('tanggal_daftar')
            ->update([
                'semester' => $semester,
                'tahun_ajaran' => $tahunAjaran,
                'tanggal_daftar' => $now,
            ]);

        $this->info("$count data ekskul_pendaftars lama berhasil diupdate otomatis.");
    }
}
