<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;

class Engenheiros extends Authenticatable
{
    use HasFactory, HasApiTokens;

    protected $table = 'engenheiros';

    protected $fillable = [
        'nome',
        'email',
        'senha',
        'crea',
        'cnpj',
    ];

    protected $hidden = [
        'senha',
        'remember_token',
    ];

    // Hash automático da senha
    public function setSenhaAttribute($value)
    {
        $this->attributes['senha'] = Hash::make($value);
    }
}