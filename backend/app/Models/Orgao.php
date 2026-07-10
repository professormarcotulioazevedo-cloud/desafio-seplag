<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Orgao extends Model
{
    use HasFactory;

    protected $fillable = ['sigla', 'nome', 'status'];

    public function orcamentos(): HasMany
    {
        return $this->hasMany(Orcamento::class);
    }
}
