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
        Schema::create('kategori_nilais', function (Blueprint $table) {
            $table->id();
            $table->string('prodi_kode');
            $table->enum('jenis_seminar', ['1', '2', '3']);
            $table->string('name');
            $table->string('slug');
            $table->float('persentase');
            $table->integer('maksimal')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategori_nilais');
    }
};
