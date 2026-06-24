<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ProdiHasKoordinator extends Model
{
    use HasFactory;

    protected $table = 'prodi_has_koordinators';

    protected $guarded = ['id'];

    public function prodi(): HasOne
    {
        return $this->hasOne(Prodi::class, 'kode', 'prodi_kode');
    }
}
