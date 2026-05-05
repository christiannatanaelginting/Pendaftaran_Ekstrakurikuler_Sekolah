<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('ekskul_pendaftars', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->after('id');
            // Jika ingin relasi foreign key ke tabel users, bisa tambahkan baris berikut:
            // $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('ekskul_pendaftars', function (Blueprint $table) {
            $table->dropColumn('user_id');
        });
    }
};
