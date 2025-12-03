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
        Schema::create('fornecedores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            
            // Dados básicos
            $table->string('nome'); // Razão social
            $table->string('nome_fantasia')->nullable();
            $table->string('cnpj', 18)->nullable();
            $table->string('inscricao_estadual')->nullable();
            
            // Contato
            $table->string('email')->nullable();
            $table->string('telefone')->nullable();
            $table->string('celular')->nullable();
            $table->string('contato')->nullable(); // Nome da pessoa de contato
            
            // Endereço
            $table->string('endereco')->nullable();
            $table->string('numero')->nullable();
            $table->string('bairro')->nullable();
            $table->string('cidade')->nullable();
            $table->string('estado', 2)->nullable();
            $table->string('cep', 9)->nullable();
            $table->string('complemento')->nullable();
            
            // Dados bancários
            $table->string('banco')->nullable();
            $table->string('agencia')->nullable();
            $table->string('conta')->nullable();
            $table->string('tipo_conta')->nullable(); // corrente, poupanca
            $table->string('pix')->nullable();
            
            // Outros
            $table->text('observacoes')->nullable();
            $table->boolean('ativo')->default(true);
            
            $table->timestamps();
            $table->softDeletes();

            // Índices para melhorar performance
            $table->index('tenant_id');
            $table->index('nome');
            $table->index('cnpj');
            $table->index('email');
            $table->index('ativo');
            
            // CNPJ único por tenant
            $table->unique(['tenant_id', 'cnpj'], 'fornecedores_tenant_cnpj_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fornecedores');
    }
};



