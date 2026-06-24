<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Tarif extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function pangkatGolongan(): HasOne
    {
        return $this->hasOne(PangkatGolongan::class, 'id', 'pangkatgolongan_id');
    }

    public function jabfung(): HasOne
    {
        return $this->hasOne(Jabfung::class, 'id', 'jabatan_id');
    }
}
