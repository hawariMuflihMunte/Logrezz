<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class LampiranJadwal extends Model
{
    use HasFactory;

    public function lampiran(): HasOne
    {
        return $this->hasOne(Lampiran::class, 'id', 'lampiran_id');
    }
}
