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
        Schema::create('tenant_configurations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->string('module_slug')->nullable(); // null = configuração global, senão = específica do módulo
            $table->string('key'); // Ex: 'estoque.tipo', 'fiscal.cnpj', 'caixa.valor_minimo'
            $table->text('value')->nullable(); // Valor em JSON ou string
            $table->string('type')->default('string'); // string, number, boolean, json
            $table->text('description')->nullable(); // Descrição da configuração
            $table->timestamps();
            
            // Índices
            $table->index('tenant_id');
            $table->index(['tenant_id', 'module_slug']);
            $table->index(['tenant_id', 'key']);
            // Evitar duplicatas: um tenant não pode ter a mesma chave duas vezes
            $table->unique(['tenant_id', 'module_slug', 'key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenant_configurations');
    }
};
