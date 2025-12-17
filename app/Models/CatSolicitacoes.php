<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatSolicitacoes extends Model
{
    protected $table = 'cat_solicitacoes';

    protected $fillable = [
        'nome'
    ];
}