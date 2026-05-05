<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('ekskul_pendaftars', function (Blueprint $table) {
            $table->dateTime('tanggal_daftar')->nullable();
            $table->dateTime('tanggal_nonaktif')->nullable();
            $table->string('status')->default('aktif');
            $table->string('semester')->nullable();
            $table->string('tahun_ajaran')->nullable();
        });
    }

    public function down()
    {
        Schema::table('ekskul_pendaftars', function (Blueprint $table) {
            $table->dropColumn(['tanggal_daftar', 'tanggal_nonaktif', 'status', 'semester', 'tahun_ajaran']);
        });
    }
};
