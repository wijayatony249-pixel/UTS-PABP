<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('meja', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->unsignedTinyInteger('kapasitas');
            $table->enum('status', ['kosong', 'terisi', 'reservasi'])->default('kosong');
        });
    }

    public function down()
    {
        Schema::dropIfExists('meja');
    }
};
