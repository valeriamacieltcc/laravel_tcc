<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Cliente;
use App\Models\Anamnese;
use App\Models\Agendamento;
use App\Models\FotoAcompanhamento;
use App\Models\AvaliacaoProcedimento;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class ClienteDemonstracaoSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Criar usuário
        $user = $this->criarUsuario();

        // 2. Criar perfil da cliente
        $cliente = $this->criarCliente($user);

        // 3. Criar anamnese
        $this->criarAnamnese($cliente);

        // 4. Criar histórico e avaliações
        $this->criarHistorico($cliente, $user);

        // 5. Criar próximo agendamento
        $this->criarProximoAgendamento($cliente);

        // 6. Criar fotos de acompanhamento
        $this->criarFotos($cliente);
    }

    /*
    |--------------------------------------------------------------------------
    | USUÁRIO
    |--------------------------------------------------------------------------
    */

    private function criarUsuario(): User
    {
        return User::updateOrCreate(
            ['email' => 'mariana.demonstracao@email.com'],
            [
                'name' => 'Mariana Oliveira Santos',
                'password' => Hash::make('Mariana@123'),
                'tipo' => 'cliente',
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PERFIL DA CLIENTE
    |--------------------------------------------------------------------------
    */

    private function criarCliente(User $user): Cliente
    {
        return Cliente::updateOrCreate(
            ['user_id' => $user->id],
            [
                'telefone' => '(15) 99999-1234',
                'data_nascimento' => '1998-05-15',
                'cpf' => '123.456.789-09',
                'cep' => '18270-000',
                'logradouro' => 'Rua das Flores',
                'numero' => '125',
                'complemento' => 'Casa 2',
                'bairro' => 'Centro',
                'cidade' => 'Tatuí',
                'estado' => 'SP',
                'foto_perfil' => 'https://i.pinimg.com/736x/03/32/9e/03329e82c55190e798fabd993b75843d.jpg',
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | ANAMNESE
    |--------------------------------------------------------------------------
    */

    private function criarAnamnese(Cliente $cliente): void
    {
        Anamnese::updateOrCreate(
            ['cliente_id' => $cliente->id],
            [
                'nome' => 'Mariana Oliveira Santos',
                'endereco' => 'Rua das Flores, 125',
                'bairro' => 'Centro',
                'cidade' => 'Tatuí',
                'estado' => 'SP',
                'cep' => '18270-000',
                'telefone' => '(15) 99999-1234',
                'celular' => '(15) 99999-1234',
                'data_nascimento' => '1998-05-15',
                'idade' => 28,
                'profissao' => 'Auxiliar administrativa',
                'estado_civil' => 'Solteira',
                'sexo' => 'Feminino',
                'nacionalidade' => 'Brasileira',
                'indicacao' => 'Redes sociais',
                'motivo_visita' => 'Cuidados com a pele e bem-estar',
                'email' => 'mariana.demonstracao@email.com',
                'como_conheceu' => 'Instagram',

                // Histórico de saúde
                'tratamento_estetico' => 'Sim',
                'tratamento_medico' => 'Não',
                'medicamentos' => 'Não',
                'alergias' => 'Não',
                'gestante' => 'Não',
                'amamentando' => 'Não',
                'diabetes' => 'Não',
                'hipertensao' => 'Não',
                'cardiaco' => 'Não',
                'circulacao' => 'Não',
                'marcapasso' => 'Não',
                'epilepsia' => 'Não',
                'hormonais' => 'Não',
                'tabagista' => 'Não',
                'alcool' => 'Não',

                'observacoes' => 'Ficha fictícia criada exclusivamente para demonstração acadêmica.',

                // Avaliação da pele
                'tipo_pele' => 'Mista',
                'tipo_pele_avaliacao' => 'Mista',
                'grau_oleosidade' => 'Moderada',
                'espessura_pele' => 'Normal',
                'acne' => 'Não',
                'manchas' => 'Sim',
                'melasma' => 'Não',
                'poros' => 'Sim',
                'rugas' => 'Não',
                'flacidez' => 'Não',
                'rosacea' => 'Não',
                'sensibilidade' => 'Não',

                'relatorio_pele' => 'Exemplo fictício de avaliação: pele mista, com leve oleosidade na zona T e pequenas manchas superficiais.',

                // Design de sobrancelhas
                'design_anterior' => 'Sim',
                'falhas' => 'Não',
                'henna' => 'Não',
                'alergia_cosmeticos' => 'Não',
                'obs_design' => 'Sem observações.',

                // Tratamento proposto
                'data_avaliacao' => '2026-11-27',
                'valor_tratamento' => 99.90,
                'forma_pagamento' => 'Pix',
                'objetivo_tratamento' => 'Melhorar a aparência e os cuidados com a pele.',
                'tratamento_proposto' => 'Limpeza de pele facial.',
                'numero_sessoes' => 1,
                'regularidade' => 'Mensal',
                'homecare' => 'Rotina básica de limpeza, hidratação e proteção solar.',
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HISTÓRICO DE PROCEDIMENTOS E AVALIAÇÕES
    |--------------------------------------------------------------------------
    */

    private function criarHistorico(Cliente $cliente, User $user): void
    {
        $historico = [
            [
                'procedimento_id' => 12,
                'data' => '2026-08-15',
                'hora' => '09:00:00',
                'nota' => 5,
                'comentario' => 'Adorei a limpeza de pele! Atendimento excelente e muito cuidadoso.',
            ],
            [
                'procedimento_id' => 1,
                'data' => '2026-09-20',
                'hora' => '14:00:00',
                'nota' => 5,
                'comentario' => 'Meu cabelo ficou muito macio, hidratado e com brilho. Recomendo!',
            ],
            [
                'procedimento_id' => 9,
                'data' => '2026-10-25',
                'hora' => '10:00:00',
                'nota' => 4,
                'comentario' => 'Uma experiência muito relaxante. Gostei bastante do atendimento.',
            ],
        ];

        foreach ($historico as $item) {

            $agendamento = Agendamento::updateOrCreate(
                [
                    'cliente_id' => $cliente->id,
                    'data_agendamento' => $item['data'],
                    'hora_agendamento' => $item['hora'],
                ],
                [
                    'procedimento_id' => $item['procedimento_id'],
                    'status' => 'concluido',
                    'observacoes_cliente' => 'Agendamento fictício para demonstração acadêmica.',
                    'observacoes_admin' => 'Procedimento realizado com sucesso.',
                ]
            );

            AvaliacaoProcedimento::updateOrCreate(
                [
                    'agendamento_id' => $agendamento->id,
                ],
                [
                    'user_id' => $user->id,
                    'procedimento_id' => $item['procedimento_id'],
                    'nota' => $item['nota'],
                    'comentario' => $item['comentario'],
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | PRÓXIMO AGENDAMENTO
    |--------------------------------------------------------------------------
    */

    private function criarProximoAgendamento(Cliente $cliente): void
    {
        $procedimentoExiste = \App\Models\Procedimento::where(
            'id',
            4
        )->exists();

        if (!$procedimentoExiste) {
            throw new RuntimeException(
                'O procedimento Reconstrução Capilar não foi encontrado.'
            );
        }

        Agendamento::updateOrCreate(
            [
                'cliente_id' => $cliente->id,
                'data_agendamento' => '2026-12-05',
                'hora_agendamento' => '14:00:00',
            ],
            [
                'procedimento_id' => 4,
                'status' => 'confirmado',
                'observacoes_cliente' => 'Deseja melhorar a saúde e a aparência dos cabelos.',
                'observacoes_admin' => 'Agendamento confirmado para demonstração.',
            ]
        );
    }

         /*
    |--------------------------------------------------------------------------
    | FOTOS DE ACOMPANHAMENTO
    |--------------------------------------------------------------------------
    */

    private function criarFotos(Cliente $cliente): void
    {
        FotoAcompanhamento::updateOrCreate(
            [
                'cliente_id' => $cliente->id,
                'procedimento' => 'Hidratação & Escova',
                'data' => '2026-02-20',
            ],
            [
                'foto_antes' => 'https://i.pinimg.com/736x/09/4e/8b/094e8bf6f76a2cb941e31eab50ca1e6e.jpg',
                'foto_depois' => 'https://i.pinimg.com/736x/96/c6/40/96c640790bb92ad22b1d08051ef59035.jpg',
                'observacao' => 'Resultado após o procedimento.',
            ]
        );

        FotoAcompanhamento::updateOrCreate(
            [
                'cliente_id' => $cliente->id,
                'procedimento' => 'Design de Sobrancelhas',
                'data' => '2026-02-10',
            ],
            [
                'foto_antes' => 'https://i.pinimg.com/736x/93/09/24/930924b6837bcb2edd224312a45d6b22.jpg',
                'foto_depois' => 'https://i.pinimg.com/736x/4c/33/33/4c333377c5109b3ff2436e6e05da5b24.jpg',
                'observacao' => 'Evolução do procedimento.',
            ]
        );

        FotoAcompanhamento::updateOrCreate(
            [
                'cliente_id' => $cliente->id,
                'procedimento' => 'Limpeza de Pele',
                'data' => '2026-01-15',
            ],
            [
                'foto_antes' => 'https://i.pinimg.com/736x/f5/f7/65/f5f7655f5150e015bc903d4c137427df.jpg',
                'foto_depois' => 'https://i.pinimg.com/736x/dc/ae/ab/dcaeab9e661f5eec81a46984d5844e93.jpg',
                'observacao' => 'Resultado após o procedimento.',
            ]
        );
    }
}