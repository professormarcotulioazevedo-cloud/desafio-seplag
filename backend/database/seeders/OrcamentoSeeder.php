<?php

namespace Database\Seeders;

use App\Models\Contrato;
use App\Models\Orcamento;
use App\Models\Orgao;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OrcamentoSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('TRUNCATE TABLE contratos, orcamentos, orgaos RESTART IDENTITY CASCADE');

        $dados = json_decode(file_get_contents(database_path('data/dados-referencia.json')), true, flags: JSON_THROW_ON_ERROR);
        mt_srand(2026);

        $orgaos = collect($dados['orgaos'])->map(function (array $orgao, int $index) {
            return Orgao::create([
                'sigla' => $orgao['sigla'],
                'nome' => $orgao['nome'],
                'status' => $index === 19 ? 'inativo' : 'ativo',
            ]);
        });

        $programas = collect($dados['programas'])->keyBy('codigo');
        $acoes = collect($dados['acoes']);
        $funcoes = collect($dados['funcoes']);
        $orcamentos = collect();

        for ($i = 1; $i <= 500; $i++) {
            $acao = $acoes->random();
            $programa = $programas[$acao['programa']];
            $funcao = $funcoes->random();
            $dotacaoInicial = $this->money(mt_rand(200000, 8000000));
            $suplementacoes = $this->money(mt_rand(0, 1800000));
            $anulacoes = $this->money(mt_rand(0, 900000));
            $dotacaoAtualizada = max(50000, $dotacaoInicial + $suplementacoes - $anulacoes);

            $scenario = match (true) {
                $i === 1 => 'executado',
                $i === 2 => 'sem_execucao',
                $i === 3 => 'saldo_negativo',
                $i === 4 => 'inconsistente',
                $i % 47 === 0 => 'nulos',
                default => 'normal',
            };

            [$empenhado, $liquidado, $pago] = $this->valoresExecucao($scenario, $dotacaoAtualizada);
            $saldo = $empenhado === null ? null : $dotacaoAtualizada - $empenhado;
            $percentual = $empenhado === null ? null : round(($empenhado / $dotacaoAtualizada) * 100, 2);
            $status = $this->status($scenario, $dotacaoAtualizada, $empenhado, $liquidado, $pago);

            $revisado = $i % 9 === 0;
            $orcamentos->push(Orcamento::create([
                'ano' => mt_rand(0, 10) > 1 ? 2026 : 2025,
                'orgao_id' => $orgaos->slice(0, 19)->random()->id,
                'unidade_gestora' => $scenario === 'nulos' ? null : collect($dados['unidades_gestoras_exemplos'])->random(),
                'programa_codigo' => $programa['codigo'],
                'programa_nome' => $programa['nome'],
                'acao_codigo' => $acao['codigo'],
                'acao_nome' => $acao['nome'],
                'funcao' => $funcao['nome'],
                'subfuncao' => collect($funcao['subfuncoes'])->random(),
                'natureza_despesa' => $scenario === 'nulos' ? null : collect($dados['naturezas_despesa'])->random(),
                'fonte_recurso' => collect($dados['fontes_recurso'])->random(),
                'dotacao_inicial' => $dotacaoInicial,
                'suplementacoes' => $suplementacoes,
                'anulacoes' => $anulacoes,
                'dotacao_atualizada' => $dotacaoAtualizada,
                'valor_empenhado' => $empenhado,
                'valor_liquidado' => $liquidado,
                'valor_pago' => $pago,
                'saldo' => $saldo,
                'percentual_execucao' => $percentual,
                'status' => $status,
                'revisado' => $revisado,
                'revisado_por' => $revisado ? 'analista@seplag.rj.gov.br' : null,
                'data_revisao' => $revisado ? now()->subDays(mt_rand(1, 45)) : null,
                'observacao_revisao' => $revisado ? 'Registro conferido no ciclo de acompanhamento mensal.' : null,
            ]));
        }

        $objetos = [
            'Manutencao predial e adequacao de unidades',
            'Aquisicao de materiais e equipamentos',
            'Prestacao de servicos especializados',
            'Modernizacao de sistemas e infraestrutura',
            'Obras de recuperacao e conservacao',
        ];

        for ($i = 1; $i <= 300; $i++) {
            $orcamento = $orcamentos->random();
            $inicio = Carbon::create(2025, mt_rand(1, 12), mt_rand(1, 24));
            $fim = (clone $inicio)->addMonths(mt_rand(4, 24));
            $status = match (true) {
                $i === 1 => 'vencido',
                $i === 2 => 'encerrado',
                $i % 17 === 0 => 'suspenso',
                $fim->isPast() => 'vencido',
                default => 'vigente',
            };

            Contrato::create([
                'orcamento_id' => $orcamento->id,
                'numero_contrato' => str_pad((string) $i, 3, '0', STR_PAD_LEFT).'/2026',
                'objeto' => collect($objetos)->random(),
                'fornecedor' => collect($dados['fornecedores'])->random(),
                'valor' => $this->money(mt_rand(50000, 3500000)),
                'inicio_vigencia' => $inicio,
                'fim_vigencia' => $fim,
                'status' => $status,
            ]);
        }
    }

    private function valoresExecucao(string $scenario, float $dotacao): array
    {
        return match ($scenario) {
            'executado' => [$dotacao * 0.995, $dotacao * 0.91, $dotacao * 0.82],
            'sem_execucao' => [0, 0, 0],
            'saldo_negativo' => [$dotacao * 1.12, $dotacao * 0.98, $dotacao * 0.88],
            'inconsistente' => [$dotacao * 0.55, $dotacao * 0.44, $dotacao * 0.50],
            'nulos' => [null, null, null],
            default => (function () use ($dotacao) {
                $empenhado = $dotacao * (mt_rand(8, 96) / 100);
                $liquidado = $empenhado * (mt_rand(45, 96) / 100);
                $pago = $liquidado * (mt_rand(50, 98) / 100);
                return [$this->money($empenhado), $this->money($liquidado), $this->money($pago)];
            })(),
        };
    }

    private function status(string $scenario, float $dotacao, ?float $empenhado, ?float $liquidado, ?float $pago): string
    {
        if ($scenario === 'nulos' || ($pago !== null && $liquidado !== null && $pago > $liquidado)) {
            return 'inconsistente';
        }
        if ($empenhado === 0.0) {
            return 'sem_execucao';
        }
        if ($empenhado !== null && $empenhado > $dotacao) {
            return 'saldo_negativo';
        }
        if ($empenhado !== null && $empenhado >= $dotacao * 0.95) {
            return 'executado';
        }

        return 'em_execucao';
    }

    private function money(float|int $value): float
    {
        return round((float) $value, 2);
    }
}
