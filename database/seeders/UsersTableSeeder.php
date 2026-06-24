<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->delete();
        
        DB::table('users')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'admin',
                'email' => 'admin@themesbrand.com',
                'email_verified_at' => NULL,
                'password' => '$2y$10$VM.iW2ACuQnGK9tRnOULr.US7CzYOhDHKDnsBMuIRbrd2JZmTzmUu',
                'avatar' => 'avatar-1.jpg',
                'remember_token' => NULL,
                'created_at' => '2024-06-24 14:19:26',
                'updated_at' => '2024-06-24 14:19:26',
            ),
        ));
    }
}