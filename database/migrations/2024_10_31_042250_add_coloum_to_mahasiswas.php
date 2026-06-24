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
        Schema::table('mahasiswas', function (Blueprint $table) {
            //
            $table->string('semester_id_mulai')->after('prodi_kode')->nullable();
            $table->date('tanggal_mulai')->after('semester_id_mulai')->nullable();
            $table->string('semester_id_selesai')->after('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->after('semester_id_selesai')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            //
            $table->dropColumn([
                'semester_id_selesai',
                'tanggal_selesai'
            ]);
        });
    }
};
