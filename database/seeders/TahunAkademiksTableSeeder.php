<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TahunAkademiksTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        DB::table('tahun_akademiks')->delete();
        
        DB::table('tahun_akademiks')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => '2024/2025',
                'semester' => 'Ganjil',
                'slug' => '2024-2025-ganjil',
                'status' => '1',
                'created_at' => '2024-06-30 13:49:32',
                'updated_at' => '2024-06-30 13:49:32',
            ),
        ));
    }
}