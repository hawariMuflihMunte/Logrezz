<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class KategoriNilai extends Model
{
    use HasFactory, Sluggable;

    protected $guarded = ['id'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['prodi_kode', 'name'],
                'separator' => '-'
            ]
        ];
    }

    public function nilai(): HasMany
    {
        return $this->hasMany(NilaiSeminar::class, 'nilai_kategori_id', 'id');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
