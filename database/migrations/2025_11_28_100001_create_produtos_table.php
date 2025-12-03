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
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('categoria_id')->nullable()->constrained('categorias')->onDelete('set null');
            
            // Dados básicos
            $table->string('nome');
            $table->text('descricao')->nullable();
            $table->string('codigo')->nullable();
            $table->string('codigo_barras', 50)->nullable();
            $table->string('unidade_medida', 10)->default('UN'); // UN, KG, LT, MT, etc
            $table->string('marca')->nullable();
            $table->string('modelo')->nullable();
            
            // Preços
            $table->decimal('preco_custo', 10, 2)->default(0);
            $table->decimal('preco_venda', 10, 2)->default(0);
            $table->decimal('preco_promocional', 10, 2)->nullable();
            $table->date('promocao_inicio')->nullable();
            $table->date('promocao_fim')->nullable();
            
            // Estoque
            $table->decimal('estoque_atual', 10, 3)->default(0);
            $table->decimal('estoque_minimo', 10, 3)->default(0);
            $table->decimal('estoque_maximo', 10, 3)->nullable();
            $table->boolean('controla_estoque')->default(true);
            
            // Campos fiscais (para uso futuro com módulo fiscal)
            $table->string('ncm', 8)->nullable(); // Nomenclatura Comum do Mercosul
            $table->string('cest', 7)->nullable(); // Código Especificador da Substituição Tributária
            $table->string('cfop', 4)->nullable(); // Código Fiscal de Operações e Prestações
            $table->integer('origem')->default(0); // 0-8 (origem da mercadoria)
            $table->string('cst_icms', 3)->nullable(); // Código de Situação Tributária do ICMS
            $table->decimal('aliquota_icms', 5, 2)->nullable(); // Alíquota do ICMS
            $table->string('cst_ipi', 2)->nullable(); // CST do IPI
            $table->decimal('aliquota_ipi', 5, 2)->nullable(); // Alíquota do IPI
            $table->string('cst_pis', 2)->nullable(); // CST do PIS
            $table->decimal('aliquota_pis', 5, 2)->nullable(); // Alíquota do PIS
            $table->string('cst_cofins', 2)->nullable(); // CST do COFINS
            $table->decimal('aliquota_cofins', 5, 2)->nullable(); // Alíquota do COFINS
            $table->string('tipo_produto', 20)->default('PRODUTO'); // PRODUTO, SERVICO
            $table->boolean('tributado')->default(true);
            
            // Status e controle
            $table->boolean('ativo')->default(true);
            $table->boolean('destaque')->default(false);
            $table->integer('peso_gramas')->nullable();
            $table->integer('largura_cm')->nullable();
            $table->integer('altura_cm')->nullable();
            $table->integer('comprimento_cm')->nullable();
            $table->text('observacoes')->nullable();
            
            $table->timestamps();
            $table->softDeletes();

            // Índices
            $table->index('tenant_id');
            $table->index('categoria_id');
            $table->index('codigo');
            $table->index('codigo_barras');
            $table->index('nome');
            $table->index('ativo');
            $table->index('ncm');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};



