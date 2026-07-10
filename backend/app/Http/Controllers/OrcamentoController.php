<?php

namespace App\Http\Controllers;

use App\Models\Orcamento;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrcamentoController
{
    public function index(Request $request): JsonResponse
    {
        $query = Orcamento::query()->with('orgao');

        if ($orgao = $request->query('orgao')) {
            $query->whereHas('orgao', fn ($q) => $q->where('sigla', 'ilike', "%{$orgao}%")->orWhere('nome', 'ilike', "%{$orgao}%"));
        }
        if ($programa = $request->query('programa')) {
            $query->where('programa_nome', 'ilike', "%{$programa}%");
        }
        if ($acao = $request->query('acao')) {
            $query->where('acao_nome', 'ilike', "%{$acao}%");
        }
        if ($ano = $request->query('ano')) {
            $query->where('ano', $ano);
        }
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        if ($min = $request->query('percentual_min')) {
            $query->where('percentual_execucao', '>=', $min);
        }
        if ($max = $request->query('percentual_max')) {
            $query->where('percentual_execucao', '<=', $max);
        }

        $sort = in_array($request->query('sort'), ['ano', 'dotacao_atualizada', 'valor_empenhado', 'percentual_execucao', 'status'], true)
            ? $request->query('sort')
            : 'id';
        $direction = $request->query('direction') === 'asc' ? 'asc' : 'desc';

        return response()->json($query->orderBy($sort, $direction)->paginate((int) $request->query('per_page', 15)));
    }

    public function show(Orcamento $orcamento): JsonResponse
    {
        return response()->json($orcamento->load(['orgao', 'contratos']));
    }

    public function revisar(Request $request, Orcamento $orcamento): JsonResponse
    {
        $data = $request->validate([
            'observacao' => ['nullable', 'string', 'max:2000'],
        ]);

        $orcamento->update([
            'revisado' => true,
            'revisado_por' => auth()->user()->email,
            'data_revisao' => now(),
            'observacao_revisao' => $data['observacao'] ?? null,
        ]);

        return response()->json($orcamento->fresh()->load(['orgao', 'contratos']));
    }
}
