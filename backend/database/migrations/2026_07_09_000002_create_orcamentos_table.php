<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orcamentos', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('ano')->index();
            $table->foreignId('orgao_id')->constrained('orgaos');
            $table->string('unidade_gestora')->nullable();
            $table->string('programa_codigo', 10);
            $table->string('programa_nome');
            $table->string('acao_codigo', 10);
            $table->string('acao_nome');
            $table->string('funcao')->nullable();
            $table->string('subfuncao')->nullable();
            $table->string('natureza_despesa')->nullable();
            $table->string('fonte_recurso')->nullable();
            $table->decimal('dotacao_inicial', 15, 2)->nullable();
            $table->decimal('suplementacoes', 15, 2)->default(0);
            $table->decimal('anulacoes', 15, 2)->default(0);
            $table->decimal('dotacao_atualizada', 15, 2)->nullable();
            $table->decimal('valor_empenhado', 15, 2)->nullable();
            $table->decimal('valor_liquidado', 15, 2)->nullable();
            $table->decimal('valor_pago', 15, 2)->nullable();
            $table->decimal('saldo', 15, 2)->nullable();
            $table->decimal('percentual_execucao', 8, 2)->nullable();
            $table->string('status')->index();
            $table->boolean('revisado')->default(false)->index();
            $table->string('revisado_por')->nullable();
            $table->timestamp('data_revisao')->nullable();
            $table->text('observacao_revisao')->nullable();
            $table->timestamps();

            $table->index(['orgao_id', 'ano']);
            $table->index(['programa_codigo', 'acao_codigo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orcamentos');
    }
};
