<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fakultas extends Model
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

    public function operator(): HasMany
    {
        return $this->hasMany(Operator::class, 'fakultas_kode', 'kode');
    }

    public function prodi(): HasMany
    {
        return $this->hasMany(Prodi::class, 'fakultas_kode', 'kode');
    }
}
