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
        Schema::create('venda_pagamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('venda_id')->constrained('vendas')->onDelete('cascade');
            
            // Informações do pagamento
            $table->string('forma_pagamento'); // dinheiro, cartao_debito, cartao_credito, pix, debito_conta
            $table->decimal('valor', 10, 2);
            $table->integer('parcelas')->default(1); // Para cartão de crédito
            $table->decimal('valor_recebido', 10, 2)->nullable(); // Para dinheiro (valor pago pelo cliente)
            $table->decimal('troco', 10, 2)->default(0); // Troco quando pagamento em dinheiro
            
            // Observações
            $table->text('observacoes')->nullable();
            
            $table->timestamps();

            // Índices
            $table->index('tenant_id');
            $table->index('venda_id');
            $table->index('forma_pagamento');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venda_pagamentos');
    }
};
