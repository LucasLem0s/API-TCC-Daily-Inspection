<?php

namespace App\Models;

use App\Enums\StatusObras;
use Illuminate\Database\Eloquent\Model;

class Obras extends Model
{
    protected $table = 'obras';

    protected $fillable = [
        'nome',
        'descricao',
        'valor_total',
        'valor_gasto',
        'data_inicio',
        'data_termino',
        'status',
        'responsavel',
        'id_condominio',
        'id_engenheiro'
    ];

    protected $cast = [
        'status' => StatusObras::class,
    ];

    public function condominio()
    {
        return $this->belongsTo(Condominios::class, 'id_condominio');
    }

    public function engenheiro()
    {
        return $this->belongsTo(Engenheiros::class, 'id_engenheiro');
    }
}
