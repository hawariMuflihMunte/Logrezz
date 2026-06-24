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
        Schema::table('dosens', function (Blueprint $table) {
            //
            $table->string('jabfung_id')->after('nidn')->nullable();
            $table->string('pangkatgolongan_id')->after('jabfung_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('dosens', function (Blueprint $table) {
            //
            $table->dropColumn([
                'jabfung_id',
                'pangkatgolongan_id'
            ]);
        });
    }
};
