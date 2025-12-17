<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mapeamentos extends Model
{
    protected $table = 'mapeamentos';

    protected $casts = [
        'facilidades' => 'array',
        'infraestrutura' => 'array'
    ];

    protected $fillable = [
        'facilidades',
        'infraestrutura',
        'observacoes',
        'id_condominio',
    ];

    public function condominio()
    {
        return $this->belongsTo(Condominios::class, 'id_condominio');
    }
}
