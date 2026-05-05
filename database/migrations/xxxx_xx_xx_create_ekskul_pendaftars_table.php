<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ekskul_pendaftars', function (Blueprint $table) {
            $table->id();
            $table->string('kelas');
            $table->string('ekskul');
            $table->timestamps();
            $table->string('name')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ekskul_pendaftars');
    }
};
