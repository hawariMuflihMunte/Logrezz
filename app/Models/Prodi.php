<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Prodi extends Model
{
    use HasFactory, Sluggable;

    protected $guarded = ['id'];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name'
            ]
        ];
    }

    public function seminar(): HasMany
    {
        return $this->hasMany(JadwalSeminar::class, 'prodi_kode', 'kode');
    }

    public function jurusan(): HasOne
    {
        return $this->hasOne(Jurusan::class, 'kode', 'jurusan_kode');
    }

    public function fakultas(): HasOne
    {
        return $this->hasOne(Fakultas::class, 'kode', 'fakultas_kode');
    }

    public function koordinator(): HasOne
    {
        return $this->hasOne(ProdiHasKoordinator::class, 'prodi_kode', 'kode');
    }

    public function kaprodi(): HasOne
    {
        return $this->hasOne(ProdiHasKaProdi::class, 'prodi_kode', 'kode');
    }

    public function mahasiswa(): HasMany
    {
        return $this->hasMany(Mahasiswa::class, 'prodi_kode', 'kode');
    }
}
