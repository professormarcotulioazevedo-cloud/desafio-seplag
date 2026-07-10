<?php

namespace Database\Factories;

use App\Models\Orgao;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrgaoFactory extends Factory
{
    protected $model = Orgao::class;

    public function definition(): array
    {
        return [
            'sigla' => strtoupper($this->faker->unique()->lexify('???')),
            'nome' => $this->faker->company(),
            'status' => 'ativo',
        ];
    }
}
