<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JurusansTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        DB::table('jurusans')->delete();
        
        DB::table('jurusans')->insert(array (
            0 => 
            array (
                'id' => 1,
                'kode' => '01',
                'name' => 'Teknik Sipil',
                'slug' => 'teknik-sipil',
                'fakultas_kode' => '01',
                'created_at' => '2024-05-20 07:07:29',
                'updated_at' => '2024-05-20 07:07:29',
            ),
            1 => 
            array (
                'id' => 2,
                'kode' => '02',
                'name' => 'Teknik Mesin',
                'slug' => 'teknik-mesin',
                'fakultas_kode' => '01',
                'created_at' => '2024-05-20 07:07:42',
                'updated_at' => '2024-05-20 07:07:42',
            ),
            2 => 
            array (
                'id' => 3,
                'kode' => '03',
                'name' => 'Teknik Industri',
                'slug' => 'teknik-industri',
                'fakultas_kode' => '01',
                'created_at' => '2024-05-20 07:07:57',
                'updated_at' => '2024-05-20 07:07:57',
            ),
            3 => 
            array (
                'id' => 4,
                'kode' => '04',
                'name' => 'Teknik Kimia',
                'slug' => 'teknik-kimia',
                'fakultas_kode' => '01',
                'created_at' => '2024-05-20 07:08:16',
                'updated_at' => '2024-05-20 07:08:16',
            ),
            4 => 
            array (
                'id' => 5,
                'kode' => '05',
                'name' => 'Teknik Elektro',
                'slug' => 'informatika',
                'fakultas_kode' => '01',
                'created_at' => '2024-05-20 07:08:28',
                'updated_at' => '2024-05-20 07:09:04',
            ),
            5 => 
            array (
                'id' => 6,
                'kode' => '06',
                'name' => 'Informatika',
                'slug' => 'informatika-2',
                'fakultas_kode' => '01',
                'created_at' => '2024-05-20 07:09:20',
                'updated_at' => '2024-05-20 07:09:20',
            ),
            6 => 
            array (
                'id' => 7,
                'kode' => '07',
                'name' => 'Manajemen',
                'slug' => 'manajemen',
                'fakultas_kode' => '02',
                'created_at' => '2024-05-20 07:09:46',
                'updated_at' => '2024-05-20 07:09:46',
            ),
            7 => 
            array (
                'id' => 8,
                'kode' => '08',
                'name' => 'Ekonomi Pembangunan',
                'slug' => 'ekonomi-pembangunan',
                'fakultas_kode' => '02',
                'created_at' => '2024-05-20 07:10:08',
                'updated_at' => '2024-05-20 07:10:08',
            ),
            8 => 
            array (
                'id' => 9,
                'kode' => '09',
                'name' => 'Akuntansi dan Bisnis',
                'slug' => 'akuntansi-dan-bisnis',
                'fakultas_kode' => '02',
                'created_at' => '2024-05-20 07:10:26',
                'updated_at' => '2024-05-20 07:10:26',
            ),
            9 => 
            array (
                'id' => 10,
                'kode' => '10',
                'name' => 'Kedokteran',
                'slug' => 'kedokteran',
                'fakultas_kode' => '06',
                'created_at' => '2024-05-20 07:11:03',
                'updated_at' => '2024-05-20 07:11:03',
            ),
            10 => 
            array (
                'id' => 11,
                'kode' => '11',
                'name' => 'Psikologi',
                'slug' => 'psikologi',
                'fakultas_kode' => '06',
                'created_at' => '2024-05-20 07:11:16',
                'updated_at' => '2024-05-20 07:11:16',
            ),
            11 => 
            array (
                'id' => 12,
                'kode' => '12',
                'name' => 'Budi Daya Pertanian',
                'slug' => 'budi-daya-pertanian',
                'fakultas_kode' => '03',
                'created_at' => '2024-05-20 07:11:40',
                'updated_at' => '2024-05-20 07:11:40',
            ),
            12 => 
            array (
                'id' => 13,
                'kode' => '13',
                'name' => 'Agribisnis',
                'slug' => 'agribisnis',
                'fakultas_kode' => '03',
                'created_at' => '2024-05-20 07:11:55',
                'updated_at' => '2024-05-20 07:11:55',
            ),
            13 => 
            array (
                'id' => 14,
                'kode' => '14',
                'name' => 'Perikanan dan Ilmu Kelautan',
                'slug' => 'perikanan-dan-ilmu-kelautan',
                'fakultas_kode' => '03',
                'created_at' => '2024-05-20 07:12:15',
                'updated_at' => '2024-05-20 07:12:15',
            ),
            14 => 
            array (
                'id' => 15,
                'kode' => '15',
                'name' => 'Antropologi dan Sosiologi',
                'slug' => 'antropologi-dan-sosiologi',
                'fakultas_kode' => '04',
                'created_at' => '2024-05-20 07:33:22',
                'updated_at' => '2024-05-20 07:33:22',
            ),
            15 => 
            array (
                'id' => 16,
                'kode' => '16',
                'name' => 'Administrasi',
                'slug' => 'administrasi',
                'fakultas_kode' => '04',
                'created_at' => '2024-05-20 09:02:15',
                'updated_at' => '2024-05-20 09:02:15',
            ),
            16 => 
            array (
                'id' => 17,
                'kode' => '17',
                'name' => 'Politik dan Komunikasi',
                'slug' => 'politik-dan-komunikasi',
                'fakultas_kode' => '04',
                'created_at' => '2024-05-20 09:02:30',
                'updated_at' => '2024-05-20 09:02:30',
            ),
            17 => 
            array (
                'id' => 18,
                'kode' => '18',
                'name' => 'Ilmu Hukum',
                'slug' => 'ilmu-hukum',
                'fakultas_kode' => '05',
                'created_at' => '2024-05-20 09:02:51',
                'updated_at' => '2024-05-20 09:02:51',
            ),
            18 => 
            array (
                'id' => 19,
                'kode' => '19',
                'name' => 'Pendidikan Ilmu Alam',
                'slug' => 'pendidikan-ilmu-alam',
                'fakultas_kode' => '07',
                'created_at' => '2024-05-20 09:03:12',
                'updated_at' => '2024-05-20 09:03:12',
            ),
            19 => 
            array (
                'id' => 20,
                'kode' => '20',
                'name' => 'Pendidikan Ilmu Terapan',
                'slug' => 'pendidikan-ilmu-terapan',
                'fakultas_kode' => '07',
                'created_at' => '2024-05-20 09:03:36',
                'updated_at' => '2024-05-20 09:03:36',
            ),
        ));
        
        
    }
}