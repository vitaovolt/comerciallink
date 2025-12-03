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
        Schema::create('inventario_itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('inventario_id')->constrained('inventarios')->onDelete('cascade');
            $table->foreignId('produto_id')->constrained('produtos')->onDelete('cascade');
            
            // Quantidades
            $table->decimal('quantidade_sistema', 10, 3); // Quantidade no sistema antes do inventário
            $table->decimal('quantidade_fisica', 10, 3); // Quantidade contada fisicamente
            $table->decimal('diferenca', 10, 3); // Diferença (física - sistema)
            
            // Observações do item
            $table->text('observacoes')->nullable();
            
            $table->timestamps();
            
            // Índices
            $table->index('tenant_id');
            $table->index('inventario_id');
            $table->index('produto_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventario_itens');
    }
};
