<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class JabfungsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('jabfungs')->delete();
        
        \DB::table('jabfungs')->insert(array (
            0 => 
            array (
                'id' => 1,
                'jabatan' => 'Pengajar',
                'created_at' => '2024-10-30 04:00:07',
                'updated_at' => '2024-10-30 04:00:07',
            ),
            1 => 
            array (
                'id' => 2,
                'jabatan' => 'Asisten Ahli',
                'created_at' => '2024-10-30 04:00:16',
                'updated_at' => '2024-10-30 04:00:16',
            ),
            2 => 
            array (
                'id' => 3,
                'jabatan' => 'Lektor',
                'created_at' => '2024-10-30 04:00:25',
                'updated_at' => '2024-10-30 04:00:25',
            ),
            3 => 
            array (
                'id' => 4,
                'jabatan' => 'Lektor Kepala',
                'created_at' => '2024-10-30 04:00:31',
                'updated_at' => '2024-10-30 04:00:31',
            ),
            4 => 
            array (
                'id' => 5,
                'jabatan' => 'Guru Besar',
                'created_at' => '2024-10-30 04:00:41',
                'updated_at' => '2024-10-30 04:00:41',
            ),
        ));
        
        
    }
}