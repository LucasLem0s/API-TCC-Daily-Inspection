<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UniMedidas extends Model
{
    protected $table = 'uni_medidas';

    protected $fillable = [
        'nome',
        'valor'
    ];
}
