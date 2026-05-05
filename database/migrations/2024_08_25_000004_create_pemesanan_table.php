<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('nomor_identitas');
            $table->string('no_hp');
            $table->foreignId('wisata_id')->constrained('wisata');
            $table->date('tanggal_kunjungan');
            $table->integer('pengunjung_dewasa')->default(0);
            $table->integer('pengunjung_anak')->default(0);
            $table->decimal('harga_tiket', 10, 2);
            $table->decimal('total_bayar', 10, 2);
            $table->boolean('setuju_syarat')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};
