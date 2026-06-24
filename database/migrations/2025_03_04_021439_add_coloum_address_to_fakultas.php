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
        Schema::table('fakultas', function (Blueprint $table) {
            $table->text('alamat')->after('slug');
            $table->char('kode_pos', 5)->after('alamat');
            $table->string('telepon')->after('kode_pos');
            $table->string('faks')->after('telepon');
            $table->string('website')->after('faks');
            $table->string('email')->after('website');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fakultas', function (Blueprint $table) {
            $table->dropColumn([
                'alamat',
                'kode_pos',
                'telepon',
                'faks',
                'websiter',
                'email',
            ]);
        });
    }
};
