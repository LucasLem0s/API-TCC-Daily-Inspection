<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitacaoAmizade extends Model
{
    protected $table = 'solicitacoes_amizade';

    protected $fillable = [
        'id_remetente',
        'tipo_remetente',
        'id_destinatario',
        'tipo_destinatario',
        'status'
    ];

    public function remetente()
    {
        return $this->morphTo(__FUNCTION__, 'tipo_remetente', 'id_remetente');
    }

    public function destinatario()
    {
        return $this->morphTo(__FUNCTION__, 'tipo_destinatario', 'id_destinatario');
    }
}

