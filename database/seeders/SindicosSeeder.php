<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class SindicosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('sindicos')->insert([
            [
                'nome' => 'Maria Santos',
                'email' => 'maria@sindico.com',
                'senha' => Hash::make('123456'),
                'cnpj' => '04.252.011/0001-10'
            ],
            [
                'nome' => 'Fabio',
                'email' => 'fabio@sindico.com',
                'senha' => Hash::make('123456'),
                'cnpj' => '40.688.134/0001-61'
            ]    
        ]);
    }
}
