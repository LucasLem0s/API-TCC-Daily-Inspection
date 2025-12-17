<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Insumos extends Model
{
    protected $table = 'insumos';

    protected $fillable = [
        'nome',
        'codigo',
        'valor_unitario',
        'descricao',
        'fornecedor',
        'id_uni_medida',
        'id_cat_insumo',
        'id_engenheiro',
        'id_fornecedor'
    ];

    public function uni_medida()
    {
        return $this->belongsTo(UniMedidas::class, 'id_uni_medida');
    }

    public function cat_insumo()
    {
        return $this->belongsTo(CatInsumos::class, 'id_cat_insumo');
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
