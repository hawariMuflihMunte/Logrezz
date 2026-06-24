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
        Schema::create('dosens', function (Blueprint $table) {
            $table->id();
            $table->string('nidn');
            $table->string('nip');
            $table->string('name');
            $table->string('slug');
            $table->string('no_hp', 16)->unique();
            $table->string('email')->unique();
            $table->string('foto')->nullable();
            $table->string('fakultas_kode', 2);
            $table->string('jurusan_kode', 2);
            $table->string('prodi_kode', 6);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dosens');
    }
};
