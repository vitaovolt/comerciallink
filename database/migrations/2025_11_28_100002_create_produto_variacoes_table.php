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
        Schema::create('produto_variacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('produto_id')->constrained('produtos')->onDelete('cascade');
            
            $table->string('nome'); // Ex: "Tamanho P", "Cor Vermelha"
            $table->string('codigo')->nullable();
            $table->string('codigo_barras', 50)->nullable();
            $table->decimal('preco_adicional', 10, 2)->default(0);
            $table->decimal('estoque_atual', 10, 3)->default(0);
            $table->boolean('ativo')->default(true);
            $table->integer('ordem')->default(0);
            
            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->index('tenant_id');
            $table->index('produto_id');
            $table->index('codigo');
            $table->index('ativo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produto_variacoes');
    }
};



