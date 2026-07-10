<?php

namespace App\Http\Controllers;

use App\Models\Contrato;
use App\Models\Orcamento;
use App\Models\Orgao;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController
{
    public function __invoke(): JsonResponse
    {
        $totais = Orcamento::query()
            ->selectRaw('COALESCE(SUM(dotacao_atualizada),0) as orcamento_total')
            ->selectRaw('COALESCE(SUM(valor_empenhado),0) as empenhado')
            ->selectRaw('COALESCE(SUM(valor_liquidado),0) as liquidado')
            ->selectRaw('COALESCE(SUM(valor_pago),0) as pago')
            ->selectRaw('COALESCE(SUM(saldo),0) as saldo')
            ->first();

        $orcamentoTotal = (float) $totais->orcamento_total;
        $empenhado = (float) $totais->empenhado;

        return response()->json([
            'total_orgaos' => Orgao::count(),
            'total_contratos' => Contrato::count(),
            'total_orcamentos' => Orcamento::count(),
            'orcamento_total' => $orcamentoTotal,
            'empenhado' => $empenhado,
            'liquidado' => (float) $totais->liquidado,
            'pago' => (float) $totais->pago,
            'saldo' => (float) $totais->saldo,
            'percentual_execucao' => $orcamentoTotal > 0 ? round(($empenhado / $orcamentoTotal) * 100, 2) : 0,
            'inconsistencias' => Orcamento::where('status', 'inconsistente')->orWhere('status', 'saldo_negativo')->count(),
            'revisados' => Orcamento::where('revisado', true)->count(),
            'ultima_atualizacao' => DB::table('orcamentos')->max('updated_at'),
        ]);
    }
}
