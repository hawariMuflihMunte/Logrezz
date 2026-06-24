<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Judul extends Model
{
    use HasFactory, Sluggable;

    protected $guarded = ['id'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['mhs_nim', 'prodi_kode', 'id'],
                'separator' => ''
            ]
        ];
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
