<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        // Tambah user_id ke ekskul_pendaftars jika belum ada
        if (!Schema::hasColumn('ekskul_pendaftars', 'user_id')) {
            Schema::table('ekskul_pendaftars', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            });
        }
        // Tambah kelas ke users jika belum ada
        if (!Schema::hasColumn('users', 'kelas')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('kelas')->nullable()->after('name');
            });
        }
    }
    public function down() {
        Schema::table('ekskul_pendaftars', function (Blueprint $table) {
            if (Schema::hasColumn('ekskul_pendaftars', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }
        });
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'kelas')) {
                $table->dropColumn('kelas');
            }
        });
    }
};
