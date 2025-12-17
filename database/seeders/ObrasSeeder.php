<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Enums\StatusObras;

class ObrasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('obras')->insert([
            [
                'nome' => 'Edifício Residencial Vila Nova',
                'descricao' => 'Construção de edifício residencial com 20 apartamentos',
                'valor_total' => 2500000.00,
                'valor_gasto' => 1125000.00,
                'data_inicio' => '2024-01-15',
                'data_termino' => '2025-06-30',
                'status' => StatusObras::PENDENTE,
                'responsavel' => 'Carlos Silva',
                'id_condominio' => '1',
                'id_engenheiro' => '1'
            ],
            [
                'nome' => 'Reforma Centro Comercial',
                'descricao' => 'Reforma completa do centro comercial downtown',
                'valor_total' => 800000.00,
                'valor_gasto' => 600000.00,
                'data_inicio' => '2024-03-01',
                'data_termino' => '2024-12-15',
                'status' => StatusObras::FINALIZADO,
                'responsavel' => 'Mariana Souza',
                'id_condominio' => '2',
                'id_engenheiro' => '2'
            ]
            ]);
    }
}
