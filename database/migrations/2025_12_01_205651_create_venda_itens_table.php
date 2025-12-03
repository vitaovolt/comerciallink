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
        Schema::create('venda_itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('venda_id')->constrained('vendas')->onDelete('cascade');
            $table->foreignId('produto_id')->constrained('produtos')->onDelete('restrict');
            
            // Informações do item
            $table->string('produto_nome'); // Snapshot do nome do produto no momento da venda
            $table->string('produto_codigo')->nullable(); // Snapshot do código
            $table->decimal('quantidade', 10, 3)->default(1);
            $table->decimal('preco_unitario', 10, 2);
            $table->decimal('desconto', 10, 2)->default(0);
            $table->decimal('subtotal', 10, 2);
            
            // Observações do item
            $table->text('observacoes')->nullable();
            
            $table->timestamps();

            // Índices
            $table->index('tenant_id');
            $table->index('venda_id');
            $table->index('produto_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venda_itens');
    }
};
