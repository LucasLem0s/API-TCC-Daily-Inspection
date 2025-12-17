<?php
    namespace Database\Seeders;

    use Illuminate\Database\Console\Seeds\WithoutModelEvents;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Database\Seeder;

    class CatInsumosSeeder extends Seeder
    {
        /**
         * Run the database seeds.
         */
        public function run(): void
        {
            DB::table('cat_insumos')->insert([
                [
                    'nome' => 'Materiais de Construção'
                ],
                [
                    'nome' => 'Estrutural',
                ],
                [
                    'nome' => 'Ferramentas',
                ],
                [
                    'nome' => 'Elétrica',
                ],
                [
                    'nome' => 'Hidráulica',
                ],
                [
                    'nome' => 'Acabamentos',
                ],
                [
                    'nome' => 'Ferramentas',
                ],
                [
                    'nome' => 'Segurança',
                ],
                [
                    'nome' => 'Isolamentos',
                ],
                [
                    'nome' => 'Coberturas',
                ],
                [
                    'nome' => 'Iluminação',
                ],
                [
                    'nome' => 'Equipamentos',
                ]
            ]);
        }
    }