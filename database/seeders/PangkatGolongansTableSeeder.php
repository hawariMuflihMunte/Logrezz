<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PangkatGolongansTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('pangkat_golongans')->delete();
        
        \DB::table('pangkat_golongans')->insert(array (
            0 => 
            array (
                'id' => 1,
                'pangkat' => 'Penata Muda Tingkat 1',
                'golongan' => 'Golongan IIIb',
                'created_at' => '2024-10-30 03:55:35',
                'updated_at' => '2024-10-30 03:55:35',
            ),
            1 => 
            array (
                'id' => 2,
                'pangkat' => 'Penata',
                'golongan' => 'Golongan IIIc',
                'created_at' => '2024-10-30 03:55:55',
                'updated_at' => '2024-10-30 03:55:55',
            ),
            2 => 
            array (
                'id' => 3,
                'pangkat' => 'Penata Tingkat I',
                'golongan' => 'Golongan IIId',
                'created_at' => '2024-10-30 03:56:09',
                'updated_at' => '2024-10-30 03:56:09',
            ),
            3 => 
            array (
                'id' => 4,
                'pangkat' => 'Pembina',
                'golongan' => 'Golongan IVa',
                'created_at' => '2024-10-30 03:56:23',
                'updated_at' => '2024-10-30 03:56:23',
            ),
            4 => 
            array (
                'id' => 5,
                'pangkat' => 'Pembina Tingkat I',
                'golongan' => 'Golongan IVb',
                'created_at' => '2024-10-30 03:57:34',
                'updated_at' => '2024-10-30 03:57:34',
            ),
            5 => 
            array (
                'id' => 6,
                'pangkat' => 'Pembina Muda',
                'golongan' => 'Golongan IVc',
                'created_at' => '2024-10-30 03:58:04',
                'updated_at' => '2024-10-30 03:58:04',
            ),
            6 => 
            array (
                'id' => 7,
                'pangkat' => 'Pembina Madya',
                'golongan' => 'Golongan IVd',
                'created_at' => '2024-10-30 03:58:19',
                'updated_at' => '2024-10-30 03:58:19',
            ),
            7 => 
            array (
                'id' => 8,
                'pangkat' => 'Pembina Utama.',
                'golongan' => 'Golongan IVe',
                'created_at' => '2024-10-30 03:58:31',
                'updated_at' => '2024-10-30 03:58:31',
            ),
        ));
        
        
    }
}