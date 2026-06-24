<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LampiransTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        DB::table('lampirans')->delete();
        
        DB::table('lampirans')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Transkrip Nilai',
                'slug' => 'transkrip-nilai',
                'format' => 'pdf',
                'upload_size' => '300',
                'status_file' => '1',
                'created_at' => '2024-06-29 13:51:12',
                'updated_at' => '2024-06-29 13:51:12',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'KRS Semester Berjalan',
                'slug' => 'krs-semester-berjalan',
                'format' => 'pdf',
                'upload_size' => '300',
                'status_file' => '1',
                'created_at' => '2024-06-29 13:51:45',
                'updated_at' => '2024-06-29 13:51:45',
            ),
        ));
    }
}