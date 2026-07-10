<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Orcamento extends Model
{
    use HasFactory;

    protected $fillable = [
        'ano',
        'orgao_id',
        'unidade_gestora',
        'programa_codigo',
        'programa_nome',
        'acao_codigo',
        'acao_nome',
        'funcao',
        'subfuncao',
        'natureza_despesa',
        'fonte_recurso',
        'dotacao_inicial',
        'suplementacoes',
        'anulacoes',
        'dotacao_atualizada',
        'valor_empenhado',
        'valor_liquidado',
        'valor_pago',
        'saldo',
        'percentual_execucao',
        'status',
        'revisado',
        'revisado_por',
        'data_revisao',
        'observacao_revisao',
    ];

    protected $casts = [
        'dotacao_inicial' => 'decimal:2',
        'suplementacoes' => 'decimal:2',
        'anulacoes' => 'decimal:2',
        'dotacao_atualizada' => 'decimal:2',
        'valor_empenhado' => 'decimal:2',
        'valor_liquidado' => 'decimal:2',
        'valor_pago' => 'decimal:2',
        'saldo' => 'decimal:2',
        'percentual_execucao' => 'decimal:2',
        'revisado' => 'boolean',
        'data_revisao' => 'datetime',
    ];

    public function orgao(): BelongsTo
    {
        return $this->belongsTo(Orgao::class);
    }

    public function contratos(): HasMany
    {
        return $this->hasMany(Contrato::class);
    }
}
