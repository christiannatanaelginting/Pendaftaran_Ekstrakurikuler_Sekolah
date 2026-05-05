g<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $table = 'pemesanan';

    protected $fillable = [
        'nama_lengkap',
        'nomor_identitas',
        'no_hp',
        'wisata_id',
        'tanggal_kunjungan',
        'pengunjung_dewasa',
        'pengunjung_anak',
        'harga_tiket',
        'total_bayar',
        'setuju_syarat'
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
        'setuju_syarat' => 'boolean'
    ];

    public function wisata()
    {
        return $this->belongsTo(Wisata::class);
    }
}
