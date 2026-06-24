<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        $this->call(RolesTableSeeder::class);
        $this->call(RoleHasPermissionsTableSeeder::class);
        $this->call(DosenSeminarsTableSeeder::class);
        $this->call(UsersTableSeeder::class);
        $this->call(ModelHasRolesTableSeeder::class);
        $this->call(DosensTableSeeder::class);
        $this->call(FakultasTableSeeder::class);
        $this->call(JadwalSeminarsTableSeeder::class);
        $this->call(JudulsTableSeeder::class);
        $this->call(JurusanHasKajursTableSeeder::class);
        $this->call(JurusansTableSeeder::class);
        $this->call(KategoriNilaisTableSeeder::class);
        $this->call(LampiranJadwalsTableSeeder::class);
        $this->call(LampiranPesertasTableSeeder::class);
        $this->call(LampiransTableSeeder::class);
        $this->call(MahasiswasTableSeeder::class);
        $this->call(ModelHasPermissionsTableSeeder::class);
        $this->call(NilaiSeminarsTableSeeder::class);
        $this->call(OperatorsTableSeeder::class);
        $this->call(PembimbingsTableSeeder::class);
        $this->call(PengujisTableSeeder::class);
        $this->call(PesertaSeminarsTableSeeder::class);
        $this->call(ProdiHasKoordinatorsTableSeeder::class);
        $this->call(ProdisTableSeeder::class);
        $this->call(TahunAkademiksTableSeeder::class);
        $this->call(JabfungsTableSeeder::class);
        $this->call(PangkatGolongansTableSeeder::class);
    }
}
