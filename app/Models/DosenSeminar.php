<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DosenSeminar extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function mahasiswa(): HasOne
    {
        return $this->hasOne(Mahasiswa::class, 'nim', 'mhs_nim');
    }

    public function jadwal(): HasOne
    {
        return $this->hasOne(JadwalSeminar::class, 'id', 'jadwal_id');
    }

    public function dosen(): HasOne
    {
        return $this->hasOne(Dosen::class, 'nidn', 'dosen_nidn');
    }

    public function peserta(): HasOne
    {
        return $this->hasOne(PesertaSeminar::class, 'id', 'peserta_id');
    }
}
