<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Permission\Traits\HasRoles;

class Dosen extends Model
{
    use HasFactory, Sluggable, HasRoles;

    protected $guarded = ['id'];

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

    public function kajur(): HasOne
    {
        return $this->hasOne(JurusanHasKajur::class, 'nip', 'nip');
    }

    public function kaprodi(): HasOne
    {
        return $this->hasOne(ProdiHasKaProdi::class, 'nip', 'nip');
    }

    public function pembimbing(): HasMany
    {
        return $this->hasMany(Pembimbing::class, 'dosen_nidn', 'nidn');
    }
    public function penguji(): HasMany
    {
        return $this->hasMany(Penguji::class, 'dosen_nidn', 'nidn');
    }

    public function jumlahBimbingan(): HasMany
    {
        return $this->hasMany(Pembimbing::class, 'dosen_nidn', 'nidn')->where('status', '0');
    }

    public function jumlahDiUji(): HasMany
    {
        return $this->hasMany(Penguji::class, 'dosen_nidn', 'nidn')->where('status', '0');
    }
}
