<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FakultasTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        DB::table('fakultas')->delete();
        
        DB::table('fakultas')->insert(array (
            0 => 
            array (
                'id' => 1,
                'kode' => '01',
                'name' => 'Fakultas Teknik',
                'slug' => 'fakultas-teknik',
                'created_at' => '2024-05-20 07:03:49',
                'updated_at' => '2024-05-20 07:03:49',
            ),
            1 => 
            array (
                'id' => 2,
                'kode' => '02',
                'name' => 'Fakultas Ekonomi dan Bisnis',
                'slug' => 'fakultas-ekonomi-dan-bisnis',
                'created_at' => '2024-05-20 07:04:01',
                'updated_at' => '2024-05-20 07:04:01',
            ),
            2 => 
            array (
                'id' => 3,
                'kode' => '03',
                'name' => 'Fakultas Pertanian',
                'slug' => 'fakultas-pertanian',
                'created_at' => '2024-05-20 07:04:12',
                'updated_at' => '2024-05-20 07:04:12',
            ),
            3 => 
            array (
                'id' => 4,
                'kode' => '04',
                'name' => 'Fakultas Ilmu Sosial dan Ilmu Politik',
                'slug' => 'fakultas-ilmu-sosial-dan-ilmu-politik',
                'created_at' => '2024-05-20 07:04:29',
                'updated_at' => '2024-05-20 07:04:29',
            ),
            4 => 
            array (
                'id' => 5,
                'kode' => '05',
                'name' => 'Fakultas Hukum',
                'slug' => 'fakultas-hukum',
                'created_at' => '2024-05-20 07:04:42',
                'updated_at' => '2024-05-20 07:04:42',
            ),
            5 => 
            array (
                'id' => 6,
                'kode' => '06',
                'name' => 'Fakultas Kedokteran',
                'slug' => 'fakultas-kedokteran',
                'created_at' => '2024-05-20 07:04:56',
                'updated_at' => '2024-05-20 07:04:56',
            ),
            6 => 
            array (
                'id' => 7,
                'kode' => '07',
                'name' => 'Fakultas Keguruan dan Ilmu Pendidikan',
                'slug' => 'fakultas-keguruan-dan-ilmu-pendidikan',
                'created_at' => '2024-05-20 07:05:40',
                'updated_at' => '2024-05-20 07:05:40',
            ),
        ));
    }
}