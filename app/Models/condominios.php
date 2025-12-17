<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Condominios extends Model
{
    protected $table = 'condominios';

    protected $fillable = [
        'nome',
        'cnpj',
        'tipo',
        'ano_construcao',
        'total_torres',
        'total_andares',
        'area_total',
        'construtora',
        'arquiteto',
        'id_endereco',
        'id_sindico',
        'id_engenheiro'
    ];

    public function endereco()
    {
        return $this->belongsTo(Enderecos::class, 'id_endereco');
    }
    
    public function sindico()
    {
        return $this->belongsTo(Sindicos::class, 'id_sindico');
    }

    public function engenheiro()
    {
        return $this->belongsTo(Engenheiros::class, 'id_engenheiro');
    }

    public function mapeamentos()
    {
        return $this->hasMany(Mapeamentos::class, 'id_condominio');
    }

    public function obras()
    {
        return $this->hasMany(Obras::class, 'id_condominio');
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($condominio) {
            // apaga endereço
            $condominio->endereco()->delete();

            // apaga mapeamentos
            $condominio->mapeamentos()->delete();

            // apaga obras se houver
            $condominio->obras()->delete();
        });
    }
}