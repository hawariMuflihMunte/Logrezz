<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        DB::table('roles')->delete();

        DB::table('roles')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Super Admin',
                'guard_name' => 'web',
                'created_at' => '2024-05-10 08:41:59',
                'updated_at' => '2024-05-10 08:41:59',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'Admin Prodi',
                'guard_name' => 'web',
                'created_at' => '2024-05-10 08:43:51',
                'updated_at' => '2024-05-10 08:43:51',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'Dosen',
                'guard_name' => 'web',
                'created_at' => '2024-05-10 08:44:00',
                'updated_at' => '2024-05-10 08:44:00',
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'Ketua Jurusan',
                'guard_name' => 'web',
                'created_at' => '2024-05-10 08:44:20',
                'updated_at' => '2024-05-10 08:44:20',
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'Ka. Program Studi',
                'guard_name' => 'web',
                'created_at' => '2024-05-10 08:44:58',
                'updated_at' => '2024-05-10 08:44:58',
            ),
            5 => 
            array (
                'id' => 6,
                'name' => 'Koordinator TGA',
                'guard_name' => 'web',
                'created_at' => '2024-05-10 08:45:10',
                'updated_at' => '2024-05-10 08:45:10',
            ),
            6 => 
            array (
                'id' => 7,
                'name' => 'Mahasiswa',
                'guard_name' => 'web',
                'created_at' => '2024-05-10 08:45:25',
                'updated_at' => '2024-05-10 08:45:25',
            ),
            7 =>
            array(
                'id' => 8,
                'name' => 'Keuangan',
                'guard_name' => 'web',
                'created_at' => '2024-05-10 08:45:36',
                'updated_at' => '2024-05-10 08:45:36',
            ),
            8 =>
            array (
                'id' => 9,
                'name' => 'Akademik',
                'guard_name' => 'web',
                'created_at' => '2024-05-10 08:45:47',
                'updated_at' => '2024-05-10 08:45:47',
            ),
            9 =>
            array (
                'id' => 10,
                'name' => 'Akademik Fakultas',
                'guard_name' => 'web',
                'created_at' => '2024-05-10 08:45:47',
                'updated_at' => '2024-05-10 08:45:47',
            ),
        ));
    }
}