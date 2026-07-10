<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contrato extends Model
{
    use HasFactory;

    protected $fillable = [
        'orcamento_id',
        'numero_contrato',
        'objeto',
        'fornecedor',
        'valor',
        'inicio_vigencia',
        'fim_vigencia',
        'status',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'inicio_vigencia' => 'date',
        'fim_vigencia' => 'date',
    ];

    public function orcamento(): BelongsTo
    {
        return $this->belongsTo(Orcamento::class);
    }
}
