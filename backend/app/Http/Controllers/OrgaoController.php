<?php

namespace App\Http\Controllers;

use App\Models\Orgao;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrgaoController
{
    public function index(Request $request): JsonResponse
    {
        $query = Orgao::query()->withCount('orcamentos')->orderBy('sigla');

        if ($search = $request->query('q')) {
            $query->where(fn ($q) => $q->where('nome', 'ilike', "%{$search}%")->orWhere('sigla', 'ilike', "%{$search}%"));
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        return response()->json($query->paginate((int) $request->query('per_page', 15)));
    }
}
