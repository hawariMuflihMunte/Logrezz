<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class JadwalSeminar extends Model
{
    use HasFactory, Sluggable;

    protected $guarded = ['id'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['semester_kode', 'prodi_kode', 'id'],
                'separator' => ''
            ]
        ];
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function semester(): HasOne
    {
        return $this->hasOne(TahunAkademik::class, 'id', 'semester_kode');
    }

    public function peserta(): HasMany
    {
        return $this->hasMany(PesertaSeminar::class, 'jadwal_id', 'id');
    }

    public function prodi(): HasOne
    {
        return $this->hasOne(Prodi::class, 'kode', 'prodi_kode');
    }
}
