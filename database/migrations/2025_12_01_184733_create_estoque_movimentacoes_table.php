<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('estoque_movimentacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('produto_id')->constrained('produtos')->onDelete('cascade');
            $table->foreignId('usuario_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Tipo de movimentação: entrada, saida, ajuste, transferencia_entrada, transferencia_saida, perda, quebra
            $table->string('tipo', 30);
            
            // Quantidade movimentada
            $table->decimal('quantidade', 10, 3);
            
            // Valor unitário (para cálculo de custo médio)
            $table->decimal('valor_unitario', 10, 2)->nullable();
            
            // Origem da movimentação (compra, venda, ajuste, etc)
            $table->string('origem', 50)->nullable(); // compra, venda, ajuste, transferencia, perda, quebra
            
            // ID da origem (ex: pedido_id, compra_id, etc)
            $table->unsignedBigInteger('origem_id')->nullable();
            
            // Destino (para transferências)
            $table->string('destino', 50)->nullable();
            $table->unsignedBigInteger('destino_id')->nullable();
            
            // Estoque antes e depois (para auditoria)
            $table->decimal('estoque_anterior', 10, 3)->nullable();
            $table->decimal('estoque_posterior', 10, 3)->nullable();
            
            // Observações
            $table->text('observacoes')->nullable();
            
            $table->timestamps();
            
            // Índices
            $table->index('tenant_id');
            $table->index('produto_id');
            $table->index('tipo');
            $table->index('origem');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estoque_movimentacoes');
    }
};
