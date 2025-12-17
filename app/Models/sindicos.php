<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;

class Sindicos extends Authenticatable
{
    use HasFactory, HasApiTokens;

    protected $table = 'sindicos';

    protected $fillable = [
        'nome',
        'email',
        'senha',
        'cnpj'
    ];

    protected $hidden = [
        'senha',
        'remember_token',
    ];

    public function setSenhaAttribute($value)
    {
        $this->attributes['senha'] = Hash::make($value);
    }
}
