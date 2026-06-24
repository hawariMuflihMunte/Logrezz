<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JurusanHasKajur extends Model
{
    use HasFactory;

    protected $table = 'jurusan_has_kajurs';

    protected $guarded = ['id'];
}
