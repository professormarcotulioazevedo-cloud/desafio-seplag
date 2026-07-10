<?php

namespace Database\Factories;

use App\Models\Orcamento;
use App\Models\Orgao;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrcamentoFactory extends Factory
{
    protected $model = Orcamento::class;

    public function definition(): array
    {
        $dotacao = $this->faker->randomFloat(2, 100000, 5000000);
        $empenhado = $dotacao * $this->faker->randomFloat(2, 0, 0.9);

        return [
            'ano' => 2026,
            'orgao_id' => Orgao::factory(),
            'unidade_gestora' => 'Subsecretaria de Planejamento',
            'programa_codigo' => '0501',
            'programa_nome' => 'Modernizacao da gestao publica',
            'acao_codigo' => '2401',
            'acao_nome' => 'Modernizacao de sistemas corporativos',
            'funcao' => 'Administracao',
            'subfuncao' => 'Planejamento e orcamento',
            'natureza_despesa' => 'Tecnologia da informacao e comunicacao',
            'fonte_recurso' => 'Tesouro estadual',
            'dotacao_inicial' => $dotacao,
            'suplementacoes' => 0,
            'anulacoes' => 0,
            'dotacao_atualizada' => $dotacao,
            'valor_empenhado' => $empenhado,
            'valor_liquidado' => $empenhado * 0.8,
            'valor_pago' => $empenhado * 0.6,
            'saldo' => $dotacao - $empenhado,
            'percentual_execucao' => ($empenhado / $dotacao) * 100,
            'status' => 'em_execucao',
        ];
    }
}
