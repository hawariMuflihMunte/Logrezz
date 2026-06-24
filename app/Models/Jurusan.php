<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Jurusan extends Model
{
    use HasFactory, Sluggable;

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

    public function fakultas(): HasOne
    {
        return $this->hasOne(Fakultas::class, 'kode', 'fakultas_kode');
    }

    public function prodi(): HasMany
    {
        return $this->hasMany(Prodi::class, 'jurusan_kode', 'kode');
    }

    public function kajur(): HasOne
    {
        return $this->hasOne(JurusanHasKajur::class, 'jurusan_kode', 'kode');
    }
}
