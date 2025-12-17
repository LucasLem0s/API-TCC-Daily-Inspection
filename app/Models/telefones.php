<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Telefones extends Model
{
    protected $table = 'telefones';

    protected $fillable = [
        'numero',
        'id_sindico',
        'id_engenheiro',
        'id_fornecedor'
    ];

    public function sindico()
    {
        return $this->belongsTo(Sindicos::class, 'id_sindico');
    }

    public function engenheiro()
    {
        return $this->belongsTo(Engenheiros::class, 'id_engenheiro');
    }

    public function fornecedor()
    {
        return $this->belongsTo(Fornecedores::class, 'id_fornecedor');
    }
}
