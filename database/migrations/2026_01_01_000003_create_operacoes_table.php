<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operacoes', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_operacao')->unique();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->foreignId('conveniada_id')->constrained('conveniadas')->cascadeOnDelete();
            $table->decimal('valor_requerido', 15, 2);
            $table->decimal('valor_desembolso', 15, 2);
            $table->decimal('valor_total_juros', 15, 2);
            $table->enum('status', ['digitando', 'pre-analise', 'em-analise', 'para-assinatura', 'assinatura-concluida', 'aprovada', 'cancelada', 'pago-ao-cliente'])->default('digitando');
            $table->decimal('taxa_operacao', 8, 4);
            $table->decimal('taxa_mora', 8, 4)->nullable();
            $table->decimal('taxa_multa', 8, 4)->nullable();
            $table->date('data_criacao');
            $table->date('data_pagamento')->nullable();
            $table->enum('produto', ['consignado', 'nao_consignado'])->default('nao_consignado');
            $table->timestamps();

            $table->index('status');
            $table->index('data_criacao');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operacoes');
    }
};
