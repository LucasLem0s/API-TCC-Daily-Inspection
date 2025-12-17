<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Solicitacoes extends Model
{
    protected $table = 'solicitacoes';

    protected $fillable = [
        'titulo',
        'local',
        'prioridade',
        'descricao',
        'categoria',
        'data_solicitacao',
        'data_resposta',
        'id_cat_solicitacoes',
        'id_condominio',
        'id_sindico',
        'id_engenheiro'
    ];

    public function cat_solicitacoes()
    {
        return $this->belongsTo(CatSolicitacoes::class, 'id_cat_solicitacoes');
    }

    public function  condominio()
    {
        return $this->belongsTo(Condominios::class, 'id_condominio');
    }

    public function sindico()
    {
        return $this->belongsTo(Sindicos::class, 'id_sindico');
    }

    public function engenheiro()
    {
        return $this->belongsTo(Engenheiros::class, 'id_engenheiro');
    }
}
