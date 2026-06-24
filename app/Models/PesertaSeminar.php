<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
// use Illuminate\Database\Eloquent\Relations\BelongsTo;
// use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PesertaSeminar extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function seminar(): HasOne
    {
        return $this->hasOne(JadwalSeminar::class, 'id', 'jadwal_id');
    }

    public function mahasiswa(): HasOne
    {
        return $this->hasOne(Mahasiswa::class, 'nim', 'mhs_nim');
    }

    public function judul(): HasOne
    {
        return $this->hasOne(Judul::class, 'id', 'judul_id');
    }

    public function pembimbing(): HasMany
    {
        return $this->hasMany(Pembimbing::class, 'mhs_nim', 'mhs_nim');
    }

    public function penguji(): HasMany
    {
        return $this->hasMany(Penguji::class, 'mhs_nim', 'mhs_nim');
    }
}
