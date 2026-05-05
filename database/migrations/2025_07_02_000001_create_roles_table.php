<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        // Ubah users table: hapus kolom role string, tambahkan foreign key
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id')->default(2); // 1: admin, 2: siswa
            $table->foreign('role_id')->references('id')->on('roles');
            $table->dropColumn('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
            $table->string('role')->default('siswa');
        });
        Schema::dropIfExists('roles');
    }
};