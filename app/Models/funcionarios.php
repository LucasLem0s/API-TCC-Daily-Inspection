<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\StatusFuncionarios;

class Funcionarios extends Model
{
    protected $table = 'funcionarios';

    protected $fillable = [
        'nome',
        'valor_hora',
        'hora_trabalhada',
        'status',
        'id_funcao',
        'id_especialidade',
        'id_obra'
    ];

    protected $casts = [
        'status' => StatusFuncionarios::class,
    ];

    public function funcao()
    {
        return $this->belongsTo(Funcoes::class, 'id_funcao');
    }

    public function especialidade()
    {
        return $this->belongsTo(Especialidades::class, 'id_especialidade');
    }

    public function obra()
    {
        return $this->belongsTo(Obras::class, 'id_obra');
    }
}
