<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DosensTableSeeder extends Seeder
{
    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        DB::table('dosens')->delete();

        $dosens = [
            // Fakultas Teknik
            ['name' => 'Dr. Budi Santoso', 'fakultas_kode' => '01', 'jurusan_kode' => '01', 'prodi_kode' => '22201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 2],
            ['name' => 'Dr. Ratna Wulandari', 'fakultas_kode' => '01', 'jurusan_kode' => '01', 'prodi_kode' => '22201', 'jabfung_id' => 2, 'pangkatgolongan_id' => 1],
            ['name' => 'Prof. Agus Sutrisno', 'fakultas_kode' => '01', 'jurusan_kode' => '01', 'prodi_kode' => '23201', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],
            ['name' => 'Dr. Siti Fatimah', 'fakultas_kode' => '01', 'jurusan_kode' => '01', 'prodi_kode' => '23201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 2],
            ['name' => 'Dr. Ahmad Yani', 'fakultas_kode' => '01', 'jurusan_kode' => '02', 'prodi_kode' => '21201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 1],
            ['name' => 'Dr. Rina Puspita', 'fakultas_kode' => '01', 'jurusan_kode' => '02', 'prodi_kode' => '21201', 'jabfung_id' => 2, 'pangkatgolongan_id' => 2],
            ['name' => 'Dr. Dian Pratama', 'fakultas_kode' => '01', 'jurusan_kode' => '03', 'prodi_kode' => '26201', 'jabfung_id' => 3, 'pangkatgolongan_id' => 1],
            ['name' => 'Prof. Hendri Wijaya', 'fakultas_kode' => '01', 'jurusan_kode' => '03', 'prodi_kode' => '26201', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],
            ['name' => 'Dr. Eka Kurniawan', 'fakultas_kode' => '01', 'jurusan_kode' => '03', 'prodi_kode' => '63315', 'jabfung_id' => 1, 'pangkatgolongan_id' => 2],
            ['name' => 'Dr. Fitri Nuraini', 'fakultas_kode' => '01', 'jurusan_kode' => '03', 'prodi_kode' => '63315', 'jabfung_id' => 2, 'pangkatgolongan_id' => 1],
            ['name' => 'Prof. Bambang Sutrisno', 'fakultas_kode' => '01', 'jurusan_kode' => '04', 'prodi_kode' => '24201', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],
            ['name' => 'Dr. Sri Wahyuni', 'fakultas_kode' => '01', 'jurusan_kode' => '04', 'prodi_kode' => '24201', 'jabfung_id' => 2, 'pangkatgolongan_id' => 1],
            ['name' => 'Dr. Surya Pratama', 'fakultas_kode' => '01', 'jurusan_kode' => '04', 'prodi_kode' => '28201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 2],
            ['name' => 'Dr. Haryanto', 'fakultas_kode' => '01', 'jurusan_kode' => '04', 'prodi_kode' => '28201', 'jabfung_id' => 2, 'pangkatgolongan_id' => 1],
            ['name' => 'Dr. Rudy Hermawan', 'fakultas_kode' => '01', 'jurusan_kode' => '05', 'prodi_kode' => '20201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 2],
            ['name' => 'Dr. Lia Kusuma', 'fakultas_kode' => '01', 'jurusan_kode' => '05', 'prodi_kode' => '20201', 'jabfung_id' => 2, 'pangkatgolongan_id' => 1],
            ['name' => 'Prof. Siti Aminah', 'fakultas_kode' => '01', 'jurusan_kode' => '05', 'prodi_kode' => '57201', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],
            ['name' => 'Dr. Agus Wibowo', 'fakultas_kode' => '01', 'jurusan_kode' => '05', 'prodi_kode' => '57201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 2],
            ['name' => 'Dr. Hanafi', 'fakultas_kode' => '01', 'jurusan_kode' => '06', 'prodi_kode' => '55201', 'jabfung_id' => 2, 'pangkatgolongan_id' => 1],
            ['name' => 'Prof. Rina Wulandari', 'fakultas_kode' => '01', 'jurusan_kode' => '06', 'prodi_kode' => '55201', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],

            // Fakultas Ekonomi dan Bisnis
            ['name' => 'Prof. Dedi Setiawan', 'fakultas_kode' => '02', 'jurusan_kode' => '07', 'prodi_kode' => '61201', 'jabfung_id' => 3, 'pangkatgolongan_id' => 2],
            ['name' => 'Dr. Rina Handayani', 'fakultas_kode' => '02', 'jurusan_kode' => '07', 'prodi_kode' => '61201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 1],
            ['name' => 'Dr. Agus Prasetyo', 'fakultas_kode' => '02', 'jurusan_kode' => '08', 'prodi_kode' => '60201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 1],
            ['name' => 'Dr. Wulan Maharani', 'fakultas_kode' => '02', 'jurusan_kode' => '08', 'prodi_kode' => '60201', 'jabfung_id' => 2, 'pangkatgolongan_id' => 2],
            ['name' => 'Prof. Budi Raharjo', 'fakultas_kode' => '02', 'jurusan_kode' => '08', 'prodi_kode' => '60202', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],
            ['name' => 'Dr. Dina Suryani', 'fakultas_kode' => '02', 'jurusan_kode' => '08', 'prodi_kode' => '60202', 'jabfung_id' => 1, 'pangkatgolongan_id' => 1],
            ['name' => 'Dr. Yani Wiryawan', 'fakultas_kode' => '02', 'jurusan_kode' => '09', 'prodi_kode' => '62201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 2],
            ['name' => 'Prof. Sari Kusuma', 'fakultas_kode' => '02', 'jurusan_kode' => '09', 'prodi_kode' => '62201', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],
            ['name' => 'Dr. Mulyadi', 'fakultas_kode' => '02', 'jurusan_kode' => '09', 'prodi_kode' => '94202', 'jabfung_id' => 1, 'pangkatgolongan_id' => 1],
            ['name' => 'Prof. Fajar Santoso', 'fakultas_kode' => '02', 'jurusan_kode' => '09', 'prodi_kode' => '94202', 'jabfung_id' => 3, 'pangkatgolongan_id' => 2],

            // Fakultas Pertanian
            ['name' => 'Prof. Aris Setiawan', 'fakultas_kode' => '03', 'jurusan_kode' => '12', 'prodi_kode' => '54211', 'jabfung_id' => 1, 'pangkatgolongan_id' => 3],
            ['name' => 'Dr. Dedi Susanto', 'fakultas_kode' => '03', 'jurusan_kode' => '12', 'prodi_kode' => '54211', 'jabfung_id' => 1, 'pangkatgolongan_id' => 2],
            ['name' => 'Dr. Agus Mulyadi', 'fakultas_kode' => '03', 'jurusan_kode' => '13', 'prodi_kode' => '54201', 'jabfung_id' => 2, 'pangkatgolongan_id' => 2],
            ['name' => 'Prof. Dian Rahmawati', 'fakultas_kode' => '03', 'jurusan_kode' => '13', 'prodi_kode' => '54201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 1],
            ['name' => 'Dr. Eko Prasetyo', 'fakultas_kode' => '03', 'jurusan_kode' => '14', 'prodi_kode' => '54241', 'jabfung_id' => 2, 'pangkatgolongan_id' => 2],
            ['name' => 'Prof. Irma Suryani', 'fakultas_kode' => '03', 'jurusan_kode' => '14', 'prodi_kode' => '54241', 'jabfung_id' => 1, 'pangkatgolongan_id' => 1],
            ['name' => 'Dr. Bambang Wijaya', 'fakultas_kode' => '03', 'jurusan_kode' => '14', 'prodi_kode' => '54243', 'jabfung_id' => 2, 'pangkatgolongan_id' => 2],
            ['name' => 'Prof. Siti Hardiyanti', 'fakultas_kode' => '03', 'jurusan_kode' => '14', 'prodi_kode' => '54243', 'jabfung_id' => 1, 'pangkatgolongan_id' => 1],

            // Fakultas Ilmu Sosial dan Ilmu Politik
            ['name' => 'Dr. Yuni Rahmawati', 'fakultas_kode' => '04', 'jurusan_kode' => '15', 'prodi_kode' => '82201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 1],
            ['name' => 'Prof. Adi Setiawan', 'fakultas_kode' => '04', 'jurusan_kode' => '15', 'prodi_kode' => '82201', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],
            ['name' => 'Dr. Rini Wulandari', 'fakultas_kode' => '04', 'jurusan_kode' => '15', 'prodi_kode' => '69201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 2],
            ['name' => 'Dr. Andi Susanto', 'fakultas_kode' => '04', 'jurusan_kode' => '15', 'prodi_kode' => '69201', 'jabfung_id' => 2, 'pangkatgolongan_id' => 1],
            ['name' => 'Dr. Arif Santoso', 'fakultas_kode' => '04', 'jurusan_kode' => '16', 'prodi_kode' => '63201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 2],
            ['name' => 'Prof. Dwi Astuti', 'fakultas_kode' => '04', 'jurusan_kode' => '16', 'prodi_kode' => '63201', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],
            ['name' => 'Dr. Arif Budiman Hartono', 'fakultas_kode' => '04', 'jurusan_kode' => '16', 'prodi_kode' => '63211', 'jabfung_id' => 1, 'pangkatgolongan_id' => 1],
            ['name' => 'Prof. Dwi Astuti Asri Wijaya', 'fakultas_kode' => '04', 'jurusan_kode' => '16', 'prodi_kode' => '63211', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],
            ['name' => 'Dr. Eka Handayani', 'fakultas_kode' => '04', 'jurusan_kode' => '17', 'prodi_kode' => '67201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 2],
            ['name' => 'Prof. Ahmad Wibowo', 'fakultas_kode' => '04', 'jurusan_kode' => '17', 'prodi_kode' => '67201', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],
            ['name' => 'Dr. Eka Rizky', 'fakultas_kode' => '04', 'jurusan_kode' => '17', 'prodi_kode' => '70201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 1],
            ['name' => 'Prof. Ahmad Aziz Haris', 'fakultas_kode' => '04', 'jurusan_kode' => '17', 'prodi_kode' => '70201', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],

            // Fakultas Hukum
            ['name' => 'Dr. Umi Ningsih', 'fakultas_kode' => '05', 'jurusan_kode' => '18', 'prodi_kode' => '74201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 1],
            ['name' => 'Prof. Tri Wahyuni', 'fakultas_kode' => '05', 'jurusan_kode' => '18', 'prodi_kode' => '74201', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],

            // Fakultas Kedokteran
            ['name' => 'Dr. Yuni Indrayani', 'fakultas_kode' => '06', 'jurusan_kode' => '10', 'prodi_kode' => '11201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 1],
            ['name' => 'Dr. Yuni Indrayani Winata', 'fakultas_kode' => '06', 'jurusan_kode' => '10', 'prodi_kode' => '11201', 'jabfung_id' => 2, 'pangkatgolongan_id' => 2],
            ['name' => 'Dr. Sari Hardiati Yuswar', 'fakultas_kode' => '06', 'jurusan_kode' => '11', 'prodi_kode' => '73201', 'jabfung_id' => 1, 'pangkatgolongan_id' => 1],
            ['name' => 'Dr. Rahaja', 'fakultas_kode' => '06', 'jurusan_kode' => '11', 'prodi_kode' => '73201', 'jabfung_id' => 2, 'pangkatgolongan_id' => 2],

            // Fakultas Keguruan dan Ilmu Pendidikan
            ['name' => 'Dr. Hari Susanto', 'fakultas_kode' => '07', 'jurusan_kode' => '19', 'prodi_kode' => '84203', 'jabfung_id' => 1, 'pangkatgolongan_id' => 2],
            ['name' => 'Dr. Ari Sumanto', 'fakultas_kode' => '07', 'jurusan_kode' => '19', 'prodi_kode' => '84203', 'jabfung_id' => 2, 'pangkatgolongan_id' => 1],
            ['name' => 'Prof. Budi Wicaksono', 'fakultas_kode' => '07', 'jurusan_kode' => '19', 'prodi_kode' => '84204', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],
            ['name' => 'Prof. Wicaksono Amri Jayadarma', 'fakultas_kode' => '07', 'jurusan_kode' => '19', 'prodi_kode' => '84204', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],
            ['name' => 'Dr. Hendr Fikri', 'fakultas_kode' => '07', 'jurusan_kode' => '20', 'prodi_kode' => '84202', 'jabfung_id' => 1, 'pangkatgolongan_id' => 2],
            ['name' => 'Dr. Fikria Aziz', 'fakultas_kode' => '07', 'jurusan_kode' => '20', 'prodi_kode' => '84202', 'jabfung_id' => 2, 'pangkatgolongan_id' => 1],
            ['name' => 'Prof. Anwar Sadat', 'fakultas_kode' => '07', 'jurusan_kode' => '20', 'prodi_kode' => '83203', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],
            ['name' => 'Prof. Amadat', 'fakultas_kode' => '07', 'jurusan_kode' => '20', 'prodi_kode' => '83203', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],
            ['name' => 'Prof. Haris Per', 'fakultas_kode' => '07', 'jurusan_kode' => '20', 'prodi_kode' => '88201', 'jabfung_id' => 3, 'pangkatgolongan_id' => 3],
            ['name' => 'Prof. Dinoria', 'fakultas_kode' => '07', 'jurusan_kode' => '20', 'prodi_kode' => '88201', 'jabfung_id' => 2, 'pangkatgolongan_id' => 1]
        ];

        foreach ($dosens as $value) {
            DB::table('dosens')->insert([
                'nidn' => '10' . rand(1000, 9999) . rand(100, 999),
                'nip' => '197' . rand(10, 99) . '102001' . rand(100, 999),
                'name' => $value['name'],
                'slug' => Str::slug($value['name']),
                'no_hp' => '0812' . rand(10000000, 99999999),
                'email' => $this->generateEmail($value['name']),
                'foto' => null,
                'fakultas_kode' => $value['fakultas_kode'],
                'jurusan_kode' => $value['jurusan_kode'],
                'prodi_kode' => $value['prodi_kode'],
                'jabfung_id' => $value['jabfung_id'],
                'pangkatgolongan_id' => $value['pangkatgolongan_id'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        foreach (Dosen::all() as $dosen) {
            $user = User::create([
                'name' => $dosen->nip,
                'email' => $dosen->email,
                'password' => Hash::make('12345678'),
                'avatar' => 'dosen-default.png',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $user->assignRole('Dosen');
        }
    }

    private function generateEmail($name)
    {
        // Remove "Dr." and "Prof." prefixes
        $name = str_replace(['Dr. ', 'Prof. '], '', $name);

        // Replace spaces with underscores and convert to lowercase
        $emailName = strtolower(str_replace(' ', '_', $name));

        return $emailName . '@unimal.ac.id';
    }
}
