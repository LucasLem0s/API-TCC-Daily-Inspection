<?php
    namespace Database\Seeders;

    use Illuminate\Database\Console\Seeds\WithoutModelEvents;
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Hash;
    use Illuminate\Database\Seeder;

    class UniMedidasSeeder extends Seeder
    {
        /**
         * Run the database seeds.
         */
        public function run(): void
        {
            DB::table('uni_medidas')->insert([
                [
                    'nome' => 'MT'
                ],
                [
                    'nome' => 'M²',
                ],
                [
                    'nome' => 'M³',
                ],
                [
                    'nome' => 'UN',
                ],
                [
                    'nome' => 'KG',
                ],
                [
                    'nome' => 'TON',
                ],
                [
                    'nome' => 'L',
                ],
                [
                    'nome' => 'GL',
                ],
                [
                    'nome' => 'PC',
                ],
                [
                    'nome' => 'CX',
                ],
                [
                    'nome' => 'SC',
                ]
            ]);
        }
    }