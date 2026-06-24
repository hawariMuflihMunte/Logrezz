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
        Schema::create('pengujis', function (Blueprint $table) {
            $table->id();
            $table->string('judul_id');
            $table->string('mhs_nim', 12);
            $table->string('dosen_nidn', 12);
            // $table->smallInteger('urutan');
            $table->date('tanggal_penunjukan');
            $table->string('semester_kode_penunjukan');
            $table->date('tanggal_selesai')->nullable();
            $table->string('semester_kode_selesai')->nullable();
            $table->enum('status', ['0', '1'])->default('0');
            $table->enum('status_bayar', ['0', '1'])->default('0');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengujis');
    }
};
