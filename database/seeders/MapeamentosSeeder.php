<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MapeamentosSeeder extends Seeder
{
    public function run()
    {
        // FACILIDADES (JSON)
        $facilidades = [
            [
                'Áreas de Lazer' => [
                    'piscinaAdulto' => true,
                    'piscinaInfantil' => false,
                    'salaoDeFestas' => true,
                    'churrasqueira' => true,
                    'playground' => true,
                    'quadraEsportiva' => false,
                    'campoFutebol' => false,
                    'quadraTenis' => false,
                    'academia' => true,
                    'salaJogos' => false,
                    'biblioteca' => true,
                    'cineminha' => false,
                    'espacoGourmet' => true,
                    'jardim' => true,
                    'pracinha' => false,
                    'trilhaCooper' => true
                ],
                'Segurança' => [
                    'portaria24h' => true,
                    'portariaComGuarita' => true,
                    'sistemaMonitoramento' => true,
                    'interfone' => true,
                    'controleAcesso' => true,
                    'guardiasSeguranca' => false,
                    'cercaEletrica' => false,
                    'alarme' => true,
                    'iluminacaoLed' => true
                ],
                'Estacionamento' => [
                    'garagemCoberta' => true,
                    'garagemDescoberta' => false,
                    'vagasVisitantes' => true,
                    'lavaCarro' => true,
                    'bicicletario' => true,
                    'carregadorEletrico' => false,
                    'manobrista' => false
                ],
                'Serviços' => [
                    'lavanderia' => true,
                    'casaZelador' => true,
                    'administracao' => true,
                    'almoxarifado' => true,
                    'deposito' => true,
                    'lixeira' => true,
                    'correios' => true,
                    'entregasDelivery' => true,
                    'pet' => true
                ],
                'Infraestrutura' => [
                    'elevadores' => true,
                    'escadarias' => true,
                    'erador' => true,
                    'caixaDagua' => true,
                    'bombaRecalque' => true,
                    'sistemaIncendio' => true,
                    'paraRaios' => false,
                    'aquecimentoSolar' => false,
                    'gasEncanado' => true
                ],
                'Saúde e Bem-estar' => [
                    'sauna' => false,
                    'spa' => false,
                    'consultorio' => true,
                    'farmacia' => false,
                    'massagem' => false
                ],
                'Comércio e Serviços' => [
                    'mercadinho' => true,
                    'padaria' => false,
                    'restaurante' => false,
                    'lanchonete' => false,
                    'cabeleireiro' => false
                ],
                'Escritórios e Negócios' => [
                    'salaReuniao' => false,
                    'coworking' => false,
                    'auditorio' => false,
                    'escritorio' => true
                ],
                'Outras Facilidades' => [
                    'solarium' => false,
                    'hidromassagem' => false,
                    'deck' => true,
                    'gazebo' => true,
                    'quiosque' => false,
                    'horta' => false,
                    'compostagem' => false,
                    'energia renovavel' => false
                ]
            ],
            [
                'Áreas de Lazer' => [
                    'piscinaAdulto' => false,
                    'piscinaInfantil' => false,
                    'salaoDeFestas' => true,
                    'churrasqueira' => false,
                    'playground' => false,
                    'quadraEsportiva' => true,
                    'campoFutebol' => true,
                    'quadraTenis' => true,
                    'academia' => true,
                    'salaJogos' => true,
                    'biblioteca' => false,
                    'cineminha' => true,
                    'espacoGourmet' => false,
                    'jardim' => true,
                    'pracinha' => true,
                    'trilhaCooper' => false
                ],
                'Segurança' => [
                    'portaria24h' => false,
                    'portariaComGuarita' => true,
                    'sistemaMonitoramento' => false,
                    'interfone' => true,
                    'controleAcesso' => false,
                    'guardiasSeguranca' => true,
                    'cercaEletrica' => true,
                    'alarme' => false,
                    'iluminacaoLed' => true
                ],
                'Estacionamento' => [
                    'garagemCoberta' => false,
                    'garagemDescoberta' => true,
                    'vagasVisitantes' => false,
                    'lavaCarro' => false,
                    'bicicletario' => false,
                    'carregadorEletrico' => true,
                    'manobrista' => true
                ],
                'Serviços' => [
                    'lavanderia' => false,
                    'casaZelador' => false,
                    'administracao' => false,
                    'almoxarifado' => true,
                    'deposito' => false,
                    'lixeira' => true,
                    'correios' => false,
                    'entregasDelivery' => false,
                    'pet' => false
                ],
                'Infraestrutura' => [
                    'elevadores' => false,
                    'escadarias' => true,
                    'erador' => false,
                    'caixaDagua' => true,
                    'bombaRecalque' => false,
                    'sistemaIncendio' => true,
                    'paraRaios' => true,
                    'aquecimentoSolar' => true,
                    'gasEncanado' => false
                ],
                'Saúde e Bem-estar' => [
                    'sauna' => true,
                    'spa' => true,
                    'consultorio' => false,
                    'farmacia' => true,
                    'massagem' => true
                ],
                'Comércio e Serviços' => [
                    'mercadinho' => false,
                    'padaria' => true,
                    'restaurante' => true,
                    'lanchonete' => true,
                    'cabeleireiro' => true
                ],
                'Escritórios e Negócios' => [
                    'salaReuniao' => true,
                    'coworking' => true,
                    'auditorio' => true,
                    'escritorio' => false
                ],
                'Outras Facilidades' => [
                    'solarium' => true,
                    'hidromassagem' => true,
                    'deck' => false,
                    'gazebo' => false,
                    'quiosque' => true,
                    'horta' => true,
                    'compostagem' => true,
                    'energia renovavel' => true
                ]
            ]
        ];

        // INFRAESTRUTURA POR CONDOMÍNIO
        $infraestruturaCondominios = [
            1 => [
                'piscina' => true,
                'academia' => true,
                'gerador' => false,
                'vaga_pcd' => true,
                'fibra_optica' => true,
                'playground' => false,
            ],
            2 => [
                'piscina' => false,
                'academia' => true,
                'gerador' => true,
                'vaga_pcd' => false,
                'fibra_optica' => true,
                'playground' => true,
            ]
        ];

        // INSERINDO
        foreach ($infraestruturaCondominios as $idCondominio => $infra) {
            DB::table('mapeamentos')->insert([
                'id_condominio' => $idCondominio,
                'facilidades'   => json_encode($facilidades, JSON_UNESCAPED_UNICODE),
                'infraestrutura'=> json_encode($infra, JSON_UNESCAPED_UNICODE),
                'observacoes'    => 'Observação inicial do mapeamento do condomínio ID ' . $idCondominio,
                'created_at'    => now(),
                'updated_at'    => now()
            ]);
        }
    }
}
