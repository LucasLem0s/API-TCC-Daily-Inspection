<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enderecos extends Model
{
    protected $table = 'enderecos';
    
    protected $fillable = [
        'logradouro',
        'bairro',
        'cidade',
        'uf',
        'cep'
    ];

    public function condominio()
    {
        return $this->hasOne(Condominios::class, 'id_endereco');
    }
}
