<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parcelas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('operacao_id')->constrained('operacoes')->cascadeOnDelete();
            $table->unsignedInteger('numero');
            $table->date('data_vencimento');
            $table->decimal('valor', 15, 2);
            $table->enum('status', ['pago', 'pendente'])->default('pendente');
            $table->timestamps();

            $table->index(['operacao_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parcelas');
    }
};
