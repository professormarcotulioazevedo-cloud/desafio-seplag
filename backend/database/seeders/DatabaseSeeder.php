<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'analista@seplag.rj.gov.br'],
            [
                'name' => 'Analista SEPLAG',
                'password' => Hash::make('orcamento@2026'),
            ]
        );

        $this->call(OrcamentoSeeder::class);
    }
}
