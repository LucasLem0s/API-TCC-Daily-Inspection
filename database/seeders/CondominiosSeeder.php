<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class CondominiosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [   
                'id' => 1,
                'nome' => 'Residencial Vila Nova',
                'cnpj' => '12358945165874',
                'tipo' => 'Residencial',
                'ano_construcao' => 2020,
                'total_torres' => 40,
                'total_andares' => 10,
                'area_total' => 5000,
                'construtora' => 'Construtora ABC',
                'arquiteto' => 'João Arquiteto',
                'endereco' => [
                    'logradouro' => 'Rua das Flores, 123',
                    'bairro' => 'Vila Nova',
                    'cidade' => 'São Paulo',
                    'uf' => 'SP',
                    'cep' => '01234567'
                ],
                'id_sindico' => '1',
                'id_engenheiro' => '1'
            ],
            [
                'id' => 2,
                'nome' => 'Centro Comercial Downtown',
                'cnpj' => '12354564465874',
                'tipo' => 'Comercial',
                'ano_construcao' => 2018,
                'total_torres' => 24,
                'total_andares' => 4,
                'area_total' => 3200,
                'construtora' => 'Construtora XYZ',
                'arquiteto' => 'Maria Arquiteta',
                'endereco' => [
                    'logradouro' => 'Av. Principal, 456',
                    'bairro' => 'Centro',
                    'cidade' => 'Rio de Janeiro',
                    'uf' => 'RJ',
                    'cep' => '20000000'
                ],
                'id_sindico' => '2',
                'id_engenheiro' => '2'
            ]
        ];

        foreach ($data as $item) {

            // insere condomínio e pega id
            $idEndereco = DB::table('enderecos')->insertGetId([
                ...$item['endereco']
            ]);

            DB::table('condominios')->insert([
                'nome' => $item['nome'],
                'cnpj' => $item['cnpj'],
                'tipo' => $item['tipo'],
                'ano_construcao' => $item['ano_construcao'],
                'total_torres' => $item['total_torres'],
                'total_andares' => $item['total_andares'],
                'area_total' => $item['area_total'],
                'construtora' => $item['construtora'],
                'arquiteto' => $item['arquiteto'],
                'id_sindico' => $item['id_sindico'],
                'id_engenheiro' => $item['id_engenheiro'],
                'id_endereco' => $idEndereco,
            ]);

        }
    }
}
