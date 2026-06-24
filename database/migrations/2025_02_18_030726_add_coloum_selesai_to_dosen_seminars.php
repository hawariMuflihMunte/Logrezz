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
        Schema::table('dosen_seminars', function (Blueprint $table) {
            $table->enum('selesai', ['0', '1'])->default('0')->after('komentar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dosen_seminars', function (Blueprint $table) {
            $table->dropColumn('selesai');
        });
    }
};
