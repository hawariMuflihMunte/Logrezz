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
        Schema::create('nilai_seminars', function (Blueprint $table) {
            $table->id();
            $table->string('nilai_kategori_id');
            $table->string('peserta_id');
            $table->string('dosen_peserta_id');
            $table->string('mhs_nim');
            $table->float('nilai');
            $table->string('nilai_')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_seminars');
    }
};
