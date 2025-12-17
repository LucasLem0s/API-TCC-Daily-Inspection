<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class EngenheirosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('engenheiros')->insert([
            [
                'nome' => 'Carlos Silva',
                'email' => 'carlos.silva@engenheiro.com',
                'senha' => Hash::make('123456'),
                'crea' => '1234567890',
                'cnpj' => '33.000.167/0001-01',
            ],
            [
                'nome' => 'Mariana Souza',
                'email' => 'mariana.souza@engenheiro.com',
                'senha' => Hash::make('123456'),
                'crea' => '9876543210',
                'cnpj' => '12.544.992/0001-05',
            ]
            ]);
    }
}
