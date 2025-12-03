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
        Schema::create('estoque_reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('produto_id')->constrained('produtos')->onDelete('cascade');
            
            // Origem da reserva (pedido, venda, etc)
            $table->string('origem_tipo', 50); // pedido, venda, etc
            $table->unsignedBigInteger('origem_id'); // ID do pedido, venda, etc
            
            // Quantidade reservada
            $table->decimal('quantidade', 10, 3);
            
            // Status: ativa, confirmada, cancelada
            $table->string('status', 20)->default('ativa');
            
            // Validade da reserva (opcional)
            $table->timestamp('validade')->nullable();
            
            // Observações
            $table->text('observacoes')->nullable();
            
            $table->timestamps();
            
            // Índices
            $table->index('tenant_id');
            $table->index('produto_id');
            $table->index('origem_tipo');
            $table->index(['origem_tipo', 'origem_id']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estoque_reservas');
    }
};
