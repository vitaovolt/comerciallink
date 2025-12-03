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
        Schema::create('produto_imagens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('produto_id')->constrained('produtos')->onDelete('cascade');
            
            $table->string('url'); // URL ou caminho da imagem
            $table->string('tipo')->default('imagem'); // imagem, thumbnail, etc
            $table->integer('ordem')->default(0);
            $table->boolean('principal')->default(false);
            $table->text('descricao')->nullable();
            
            $table->timestamps();

            // Índices
            $table->index('tenant_id');
            $table->index('produto_id');
            $table->index('principal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produto_imagens');
    }
};



