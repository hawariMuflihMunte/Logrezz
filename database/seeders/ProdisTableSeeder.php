<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdisTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        DB::table('prodis')->delete();
        
        DB::table('prodis')->insert(array (
            0 => 
            array (
                'id' => 1,
                'kode' => '22201',
                'name' => 'Teknik Sipil',
                'slug' => 'teknik-sipil',
                'jurusan_kode' => '01',
                'fakultas_kode' => '01',
                'created_at' => '2024-05-21 02:30:59',
                'updated_at' => '2024-05-21 02:30:59',
            ),
            1 => 
            array (
                'id' => 2,
                'kode' => '23201',
                'name' => 'Arsitektur',
                'slug' => 'arsitektur',
                'jurusan_kode' => '01',
                'fakultas_kode' => '01',
                'created_at' => '2024-05-21 02:31:58',
                'updated_at' => '2024-05-21 02:31:58',
            ),
            2 => 
            array (
                'id' => 3,
                'kode' => '21201',
                'name' => 'Teknik Mesin',
                'slug' => 'teknik-mesin',
                'jurusan_kode' => '02',
                'fakultas_kode' => '01',
                'created_at' => '2024-05-21 02:32:19',
                'updated_at' => '2024-05-21 02:32:19',
            ),
            3 => 
            array (
                'id' => 4,
                'kode' => '26201',
                'name' => 'Teknik Industri',
                'slug' => 'teknik-industri',
                'jurusan_kode' => '03',
                'fakultas_kode' => '01',
                'created_at' => '2024-05-21 02:32:44',
                'updated_at' => '2024-05-21 02:32:44',
            ),
            4 => 
            array (
                'id' => 5,
                'kode' => '63315',
                'name' => 'Teknik Logistik',
                'slug' => 'teknik-logistik',
                'jurusan_kode' => '03',
                'fakultas_kode' => '01',
                'created_at' => '2024-05-21 02:33:13',
                'updated_at' => '2024-05-21 02:33:13',
            ),
            5 => 
            array (
                'id' => 6,
                'kode' => '24201',
                'name' => 'Teknik Kimia',
                'slug' => 'teknik-kimia',
                'jurusan_kode' => '04',
                'fakultas_kode' => '01',
                'created_at' => '2024-05-21 02:33:34',
                'updated_at' => '2024-05-21 02:33:34',
            ),
            6 => 
            array (
                'id' => 7,
                'kode' => '28201',
                'name' => 'Teknik Material',
                'slug' => 'teknik-material',
                'jurusan_kode' => '04',
                'fakultas_kode' => '01',
                'created_at' => '2024-05-21 02:33:51',
                'updated_at' => '2024-05-21 02:33:51',
            ),
            7 => 
            array (
                'id' => 8,
                'kode' => '20201',
                'name' => 'Teknik Elektro',
                'slug' => 'teknik-elektro',
                'jurusan_kode' => '05',
                'fakultas_kode' => '01',
                'created_at' => '2024-05-21 02:34:24',
                'updated_at' => '2024-05-21 02:34:24',
            ),
            8 => 
            array (
                'id' => 9,
                'kode' => '57201',
                'name' => 'Sistem Informasi',
                'slug' => 'sistem-informasi',
                'jurusan_kode' => '05',
                'fakultas_kode' => '01',
                'created_at' => '2024-05-21 02:34:48',
                'updated_at' => '2024-05-21 02:34:48',
            ),
            9 => 
            array (
                'id' => 10,
                'kode' => '55201',
                'name' => 'Teknik Informatika',
                'slug' => 'teknik-informatika',
                'jurusan_kode' => '06',
                'fakultas_kode' => '01',
                'created_at' => '2024-05-21 02:35:10',
                'updated_at' => '2024-05-21 02:35:10',
            ),
            10 => 
            array (
                'id' => 11,
                'kode' => '61201',
                'name' => 'Manajemen',
                'slug' => 'manajemen',
                'jurusan_kode' => '07',
                'fakultas_kode' => '02',
                'created_at' => '2024-05-21 02:36:32',
                'updated_at' => '2024-05-21 02:36:32',
            ),
            11 => 
            array (
                'id' => 12,
                'kode' => '60201',
                'name' => 'Ekonomi Pembangunan',
                'slug' => 'ekonomi-pembangunan',
                'jurusan_kode' => '08',
                'fakultas_kode' => '02',
                'created_at' => '2024-05-21 02:37:05',
                'updated_at' => '2024-05-21 02:37:05',
            ),
            12 => 
            array (
                'id' => 13,
                'kode' => '60202',
                'name' => 'Ekonomi Syariah',
                'slug' => 'ekonomi-syariah',
                'jurusan_kode' => '08',
                'fakultas_kode' => '02',
                'created_at' => '2024-05-21 02:37:50',
                'updated_at' => '2024-05-21 02:37:50',
            ),
            13 => 
            array (
                'id' => 14,
                'kode' => '62201',
                'name' => 'Akuntansi',
                'slug' => 'akuntansi',
                'jurusan_kode' => '09',
                'fakultas_kode' => '02',
                'created_at' => '2024-05-21 02:38:16',
                'updated_at' => '2024-05-21 02:38:16',
            ),
            14 => 
            array (
                'id' => 15,
                'kode' => '94202',
                'name' => 'Kewirausahaan',
                'slug' => 'kewirausahaan',
                'jurusan_kode' => '09',
                'fakultas_kode' => '02',
                'created_at' => '2024-05-21 02:38:45',
                'updated_at' => '2024-05-21 02:38:45',
            ),
            15 => 
            array (
                'id' => 16,
                'kode' => '11201',
                'name' => 'Pendidikan Dokter',
                'slug' => 'pendidikan-dokter',
                'jurusan_kode' => '10',
                'fakultas_kode' => '06',
                'created_at' => '2024-05-21 02:40:24',
                'updated_at' => '2024-05-21 02:40:24',
            ),
            16 => 
            array (
                'id' => 17,
                'kode' => '73201',
                'name' => 'Psikologi',
                'slug' => 'psikologi',
                'jurusan_kode' => '11',
                'fakultas_kode' => '06',
                'created_at' => '2024-05-21 02:40:48',
                'updated_at' => '2024-05-21 02:40:48',
            ),
            17 => 
            array (
                'id' => 18,
                'kode' => '54211',
                'name' => 'Agroekoteknologi',
                'slug' => 'agroekoteknologi',
                'jurusan_kode' => '12',
                'fakultas_kode' => '03',
                'created_at' => '2024-05-21 02:43:02',
                'updated_at' => '2024-05-21 02:43:02',
            ),
            18 => 
            array (
                'id' => 19,
                'kode' => '54201',
                'name' => 'Agribisnis',
                'slug' => 'agribisnis',
                'jurusan_kode' => '13',
                'fakultas_kode' => '03',
                'created_at' => '2024-05-21 02:43:38',
                'updated_at' => '2024-05-21 02:43:38',
            ),
            19 => 
            array (
                'id' => 20,
                'kode' => '54241',
                'name' => 'Ilmu Kelautan',
                'slug' => 'ilmu-kelautan',
                'jurusan_kode' => '14',
                'fakultas_kode' => '03',
                'created_at' => '2024-05-21 02:44:08',
                'updated_at' => '2024-05-21 02:44:08',
            ),
            20 => 
            array (
                'id' => 21,
                'kode' => '54243',
                'name' => 'Akuakultur',
                'slug' => 'akuakultur',
                'jurusan_kode' => '14',
                'fakultas_kode' => '03',
                'created_at' => '2024-05-21 02:44:50',
                'updated_at' => '2024-05-21 02:44:50',
            ),
            21 => 
            array (
                'id' => 22,
                'kode' => '82201',
                'name' => 'Antropologi',
                'slug' => 'antropologi',
                'jurusan_kode' => '15',
                'fakultas_kode' => '04',
                'created_at' => '2024-05-21 02:45:19',
                'updated_at' => '2024-05-21 02:45:19',
            ),
            22 => 
            array (
                'id' => 23,
                'kode' => '69201',
                'name' => 'Sosiologi',
                'slug' => 'sosiologi',
                'jurusan_kode' => '15',
                'fakultas_kode' => '04',
                'created_at' => '2024-05-21 02:46:05',
                'updated_at' => '2024-05-21 02:46:05',
            ),
            23 => 
            array (
                'id' => 24,
                'kode' => '63201',
                'name' => 'Administrasi Publik',
                'slug' => 'administrasi-publik',
                'jurusan_kode' => '16',
                'fakultas_kode' => '04',
                'created_at' => '2024-05-21 02:46:51',
                'updated_at' => '2024-05-21 02:46:51',
            ),
            24 => 
            array (
                'id' => 25,
                'kode' => '63211',
                'name' => 'Administrasi Bisnis',
                'slug' => 'administrasi-bisnis',
                'jurusan_kode' => '16',
                'fakultas_kode' => '04',
                'created_at' => '2024-05-21 02:49:06',
                'updated_at' => '2024-05-21 02:49:06',
            ),
            25 => 
            array (
                'id' => 26,
                'kode' => '67201',
                'name' => 'Ilmu Politik',
                'slug' => 'ilmu-politik',
                'jurusan_kode' => '17',
                'fakultas_kode' => '04',
                'created_at' => '2024-05-21 02:51:00',
                'updated_at' => '2024-05-21 02:51:00',
            ),
            26 => 
            array (
                'id' => 27,
                'kode' => '70201',
                'name' => 'Ilmu Komunikasi',
                'slug' => 'ilmu-komunikasi',
                'jurusan_kode' => '17',
                'fakultas_kode' => '04',
                'created_at' => '2024-05-21 02:52:18',
                'updated_at' => '2024-05-21 02:52:18',
            ),
            27 => 
            array (
                'id' => 28,
                'kode' => '74201',
                'name' => 'Hukum',
                'slug' => 'hukum',
                'jurusan_kode' => '18',
                'fakultas_kode' => '05',
                'created_at' => '2024-05-21 02:54:09',
                'updated_at' => '2024-05-21 02:54:09',
            ),
            28 => 
            array (
                'id' => 29,
                'kode' => '84203',
                'name' => 'Pendidikan Fisika',
                'slug' => 'pendidikan-fisika',
                'jurusan_kode' => '19',
                'fakultas_kode' => '07',
                'created_at' => '2024-05-21 02:55:12',
                'updated_at' => '2024-05-21 02:55:12',
            ),
            29 => 
            array (
                'id' => 30,
                'kode' => '84204',
                'name' => 'Pendidikan Kimia',
                'slug' => 'pendidikan-kimia',
                'jurusan_kode' => '19',
                'fakultas_kode' => '07',
                'created_at' => '2024-05-21 02:55:45',
                'updated_at' => '2024-05-21 02:55:45',
            ),
            30 => 
            array (
                'id' => 31,
                'kode' => '84202',
                'name' => 'Pendidikan Matematika',
                'slug' => 'pendidikan-matematika',
                'jurusan_kode' => '20',
                'fakultas_kode' => '07',
                'created_at' => '2024-05-21 02:56:23',
                'updated_at' => '2024-05-21 02:56:23',
            ),
            31 => 
            array (
                'id' => 32,
                'kode' => '83203',
                'name' => 'Pendidikan Vokasional Teknik Mesin',
                'slug' => 'pendidikan-vokasional-teknik-mesin',
                'jurusan_kode' => '20',
                'fakultas_kode' => '07',
                'created_at' => '2024-05-21 02:56:47',
                'updated_at' => '2024-05-21 02:56:47',
            ),
            32 => 
            array (
                'id' => 33,
                'kode' => '88201',
                'name' => 'Pendidikan Bahasa Indonesia',
                'slug' => 'pendidikan-bahasa-indonesia',
                'jurusan_kode' => '20',
                'fakultas_kode' => '07',
                'created_at' => '2024-05-21 02:57:40',
                'updated_at' => '2024-05-21 02:57:40',
            ),
        ));
    }
}