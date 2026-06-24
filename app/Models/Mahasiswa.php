<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Permission\Traits\HasRoles;

class Mahasiswa extends Model
{
    use HasFactory, Sluggable, HasRoles;

    protected $guarded = ['id'];

    protected $guard_name = 'web';

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name'
            ]
        ];
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function jurusan(): HasOne
    {
        return $this->hasOne(Jurusan::class, 'kode', 'jurusan_kode');
    }

    public function fakultas(): HasOne
    {
        return $this->hasOne(Fakultas::class, 'kode', 'fakultas_kode');
    }

    public function prodi(): HasOne
    {
        return $this->hasOne(Prodi::class, 'kode', 'prodi_kode');
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'email');
    }

    public function judul(): HasMany
    {
        return $this->hasMany(Judul::class, 'mhs_nim', 'nim');
    }

    public function pembimbing(): HasMany
    {
        return $this->hasMany(Pembimbing::class, 'mhs_nim', 'nim');
    }

    public function penguji(): HasMany
    {
        return $this->hasMany(Penguji::class, 'mhs_nim', 'nim');
    }

    public function judulLulus(): HasOne
    {
        return $this->hasOne(Judul::class, 'mhs_nim', 'nim')->where('status', '1');
    }

    public function seminar(): HasMany
    {
        return $this->hasMany(PesertaSeminar::class, 'mhs_nim', 'nim');
    }

    public function jenisSeminars(): HasManyThrough
    {
        return $this->hasManyThrough(JadwalSeminar::class, PesertaSeminar::class, 'mhs_nim', 'id', 'nim', 'jadwal_id');
    }
}
