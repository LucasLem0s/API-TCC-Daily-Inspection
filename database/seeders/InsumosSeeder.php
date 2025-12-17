<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class InsumosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('insumos')->insert([
            [
                'nome' => 'Materiais de Construção',
                'email' => 'carlos.silva@engenheiro.com',
                'senha' => Hash::make('123456'),
                'crea' => '1234567890',
                'cnpj' => '12345678000190',
            ],
            [
                'nome' => 'Mariana Souza',
                'email' => 'mariana.souza@engenheiro.com',
                'senha' => Hash::make('123456'),
                'crea' => '9876543210',
                'cnpj' => '10987654000121',
            ]
            ]);
    }
}

Materiais de Construção</option>
            <option value="Estrutural">Estrutural</option>
            <option value="Ferramentas">Ferramentas</option>
            <option value="Elétrica">Elétrica</option>
            <option value="Hidráulica">Hidráulica</option>
            <option value="Acabamentos">Acabamentos</option>
            <option value="Segurança">Segurança</option>
            <option value="Isolamentos">Isolamentos</option>
            <option value="Coberturas">Coberturas</option>
            <option value="Iluminação">Iluminação<