<?php

namespace App\Http\Controllers;

use App\Models\Contrato;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContratoController
{
    public function index(Request $request): JsonResponse
    {
        $query = Contrato::query()->with('orcamento.orgao');

        if ($orgao = $request->query('orgao')) {
            $query->whereHas('orcamento.orgao', fn ($q) => $q->where('sigla', 'ilike', "%{$orgao}%")->orWhere('nome', 'ilike', "%{$orgao}%"));
        }
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }
        if ($fornecedor = $request->query('fornecedor')) {
            $query->where('fornecedor', 'ilike', "%{$fornecedor}%");
        }

        return response()->json($query->orderByDesc('valor')->paginate((int) $request->query('per_page', 15)));
    }
}
