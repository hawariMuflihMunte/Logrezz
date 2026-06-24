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
        Schema::table('pengujis', function (Blueprint $table) {
            $table->enum('jenis', ['0', '1'])->default('0')->after('dosen_nidn');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengujis', function (Blueprint $table) {
            $table->dropColumn([
                'jenis'
            ]);
        });
    }
};
