<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class MahasiswasTableSeeder extends Seeder
{
    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        DB::table('mahasiswas')->delete();

        $faker = Faker::create('id_ID');

        // Array to store Prodi codes
        $prodiCodes = [
            '22201', '23201', '21201', '26201', '63315', '24201', '28201', '20201', 
            '57201', '55201', '61201', '60201', '60202', '62201', '94202', '54211', 
            '54201', '54241', '54243', '82201', '69201', '63201', '63211', '67201', 
            '70201', '74201', '11201', '73201', '84203', '84204', '84202', '83203', 
            '88201'
        ];

        // Loop through each Prodi code and create 5 students per Prodi
        foreach ($prodiCodes as $prodiCode) {
            for ($i = 0; $i < 5; $i++) {
                $firstName = $faker->firstName;
                $lastName = $faker->lastName;
                $nim = $faker->unique()->numerify('20########');
                $email = strtolower($firstName) . '.' . $nim . '@mhs.unimal.ac.id';

                DB::table('mahasiswas')->insert([
                    'nim' => $nim,
                    'name' => "$firstName $lastName",
                    'slug' => Str::slug("$firstName $lastName"),
                    'no_hp' => '0812' . rand(10000000, 99999999),
                    'email' => $email,
                    'foto' => null,
                    'tahun_masuk' => $faker->numberBetween(2018, 2021),
                    'tgl_lahir' => $faker->dateTimeBetween('1998-01-01', '2005-12-31')->format('Y-m-d'),
                    'jenis_kelamin' => $faker->randomElement(['Laki-Laki', 'Perempuan']),
                    'fakultas_kode' => $this->getFakultasKodeByProdi($prodiCode),
                    'jurusan_kode' => $this->getJurusanKodeByProdi($prodiCode),
                    'prodi_kode' => $prodiCode,
                    'proses_ta' => '0',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        foreach (Mahasiswa::all() as $mahasiswa) {
            User::create([
                'name' => $mahasiswa->nim,
                'email' => $mahasiswa->email,
                'avatar' => 'user-dummy-img.jpg',
                'password' => Hash::make('12345678'),
                'created_at' => now(),
                'updated_at' => now(),
            ])->assignRole('Mahasiswa');
        }
    }

    /**
     * Get Fakultas Kode based on Prodi Kode
     *
     * @param string $prodiCode
     * @return string
     */
    private function getFakultasKodeByProdi($prodiCode)
    {
        $mapping = [
            '22201' => '01', '23201' => '01', '21201' => '01', '26201' => '01',
            '63315' => '01', '24201' => '01', '28201' => '01', '20201' => '01',
            '57201' => '01', '55201' => '01', '61201' => '02', '60201' => '02',
            '60202' => '02', '62201' => '02', '94202' => '02', '54211' => '03',
            '54201' => '03', '54241' => '03', '54243' => '03', '82201' => '04',
            '69201' => '04', '63201' => '04', '63211' => '04', '67201' => '04',
            '70201' => '04', '74201' => '05', '11201' => '06', '73201' => '06',
            '84203' => '07', '84204' => '07', '84202' => '07', '83203' => '07',
            '88201' => '07'
        ];
        return $mapping[$prodiCode];
    }

    /**
     * Get Jurusan Kode based on Prodi Kode
     *
     * @param string $prodiCode
     * @return string
     */
    private function getJurusanKodeByProdi($prodiCode)
    {
        $mapping = [
            '22201' => '01', '23201' => '01', '21201' => '02', '26201' => '03',
            '63315' => '03', '24201' => '04', '28201' => '04', '20201' => '05',
            '57201' => '05', '55201' => '06', '61201' => '07', '60201' => '08',
            '60202' => '08', '62201' => '09', '94202' => '09', '54211' => '12',
            '54201' => '13', '54241' => '14', '54243' => '14', '82201' => '15',
            '69201' => '15', '63201' => '16', '63211' => '16', '67201' => '17',
            '70201' => '17', '74201' => '18', '11201' => '10', '73201' => '11',
            '84203' => '19', '84204' => '19', '84202' => '20', '83203' => '20',
            '88201' => '20'
        ];
        return $mapping[$prodiCode];
    }
}