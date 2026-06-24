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
        Schema::create('peserta_seminars', function (Blueprint $table) {
            $table->id();
            $table->string('jadwal_id');
            $table->string('judul_id');
            $table->string('mhs_nim');
            $table->string('prodi_kode');
            $table->string('ruang')->nullable();
            $table->datetime('tanggal')->nullable();
            $table->enum('status', ['0', '1'])->default('0');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peserta_seminars');
    }
};
