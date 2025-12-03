<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use Tests\Traits\TenantTestCase;
use App\Core\Services\ProdutoService;
use App\Models\Produto;
use App\Models\Categoria;
use App\Models\ProdutoVariacao;

class ProdutoServiceTest extends TestCase
{
    use TenantTestCase;

    protected ProdutoService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ProdutoService();
    }

    /**
     * Testa criação de produto
     */
    public function test_cria_produto_com_sucesso(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $categoria = Categoria::factory()->create(['tenant_id' => $tenant->id]);
        $this->setCurrentTenant($tenant);

        // Act
        $produto = $this->service->create([
            'nome' => 'Produto Teste',
            'categoria_id' => $categoria->id,
            'preco_venda' => 100.00,
            'unidade_medida' => 'UN',
        ]);

        // Assert
        $this->assertNotNull($produto);
        $this->assertEquals('Produto Teste', $produto->nome);
        $this->assertEquals($tenant->id, $produto->tenant_id);
        $this->assertEquals($categoria->id, $produto->categoria_id);
    }

    /**
     * Testa que produto criado tem tenant_id automaticamente
     */
    public function test_produto_tem_tenant_id_automatico(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $categoria = Categoria::factory()->create(['tenant_id' => $tenant->id]);
        $this->setCurrentTenant($tenant);

        // Act
        $produto = $this->service->create([
            'nome' => 'Produto Teste',
            'categoria_id' => $categoria->id,
        ]);

        // Assert
        $this->assertNotNull($produto->tenant_id);
        $this->assertEquals($tenant->id, $produto->tenant_id);
    }

    /**
     * Testa atualização de produto
     */
    public function test_atualiza_produto_com_sucesso(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $categoria = Categoria::factory()->create(['tenant_id' => $tenant->id]);
        $this->setCurrentTenant($tenant);

        $produto = Produto::factory()->create([
            'tenant_id' => $tenant->id,
            'categoria_id' => $categoria->id,
            'nome' => 'Produto Original',
        ]);

        // Act
        $produtoAtualizado = $this->service->update($produto, [
            'nome' => 'Produto Atualizado',
            'preco_venda' => 150.00,
        ]);

        // Assert
        $this->assertEquals('Produto Atualizado', $produtoAtualizado->nome);
        $this->assertEquals(150.00, $produtoAtualizado->preco_venda);
    }

    /**
     * Testa remoção de produto (soft delete)
     */
    public function test_remove_produto_com_soft_delete(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $categoria = Categoria::factory()->create(['tenant_id' => $tenant->id]);
        $this->setCurrentTenant($tenant);

        $produto = Produto::factory()->create([
            'tenant_id' => $tenant->id,
            'categoria_id' => $categoria->id,
        ]);

        // Act
        $resultado = $this->service->delete($produto);

        // Assert
        $this->assertTrue($resultado);
        $this->assertSoftDeleted('produtos', ['id' => $produto->id]);
    }

    /**
     * Testa listagem de produtos com filtros
     */
    public function test_lista_produtos_com_filtros(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $categoria = Categoria::factory()->create(['tenant_id' => $tenant->id]);
        $this->setCurrentTenant($tenant);

        Produto::factory()->count(3)->create([
            'tenant_id' => $tenant->id,
            'categoria_id' => $categoria->id,
            'ativo' => true,
        ]);

        Produto::factory()->count(2)->create([
            'tenant_id' => $tenant->id,
            'categoria_id' => $categoria->id,
            'ativo' => false,
        ]);

        // Act - Filtrar apenas ativos
        $produtos = $this->service->list(['ativo' => true], 15);

        // Assert
        $this->assertCount(3, $produtos->items());
        $produtos->each(function ($produto) {
            $this->assertTrue($produto->ativo);
        });
    }

    /**
     * Testa busca de produto por ID
     */
    public function test_busca_produto_por_id(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $categoria = Categoria::factory()->create(['tenant_id' => $tenant->id]);
        $this->setCurrentTenant($tenant);

        $produto = Produto::factory()->create([
            'tenant_id' => $tenant->id,
            'categoria_id' => $categoria->id,
        ]);

        // Act
        $produtoEncontrado = $this->service->find($produto->id);

        // Assert
        $this->assertNotNull($produtoEncontrado);
        $this->assertEquals($produto->id, $produtoEncontrado->id);
    }

    /**
     * Testa criação de produto com variações
     */
    public function test_cria_produto_com_variacoes(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $categoria = Categoria::factory()->create(['tenant_id' => $tenant->id]);
        $this->setCurrentTenant($tenant);

        // Act
        $produto = $this->service->create([
            'nome' => 'Produto com Variações',
            'categoria_id' => $categoria->id,
            'preco_venda' => 100.00,
            'variacoes' => [
                [
                    'nome' => 'Pequeno',
                    'preco_adicional' => 0.00,
                    'ativo' => true,
                ],
                [
                    'nome' => 'Grande',
                    'preco_adicional' => 20.00,
                    'ativo' => true,
                ],
            ],
        ]);

        // Assert
        $this->assertNotNull($produto);
        $this->assertCount(2, $produto->variacoes);
        $this->assertEquals('Pequeno', $produto->variacoes->first()->nome);
        $this->assertEquals('Grande', $produto->variacoes->last()->nome);
        $this->assertEquals(20.00, $produto->variacoes->last()->preco_adicional);
        
        // Verificar que variações têm tenant_id
        $produto->variacoes->each(function ($variacao) use ($tenant) {
            $this->assertEquals($tenant->id, $variacao->tenant_id);
        });
    }

    /**
     * Testa atualização de produto com variações
     */
    public function test_atualiza_produto_com_variacoes(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $categoria = Categoria::factory()->create(['tenant_id' => $tenant->id]);
        $this->setCurrentTenant($tenant);

        $produto = Produto::factory()->create([
            'tenant_id' => $tenant->id,
            'categoria_id' => $categoria->id,
        ]);

        $variacao1 = ProdutoVariacao::factory()->create([
            'tenant_id' => $tenant->id,
            'produto_id' => $produto->id,
            'nome' => 'Variação Original',
        ]);

        // Act - Atualizar produto e variações
        $produtoAtualizado = $this->service->update($produto, [
            'nome' => 'Produto Atualizado',
            'variacoes' => [
                [
                    'id' => $variacao1->id,
                    'nome' => 'Variação Atualizada',
                    'preco_adicional' => 10.00,
                ],
                [
                    'nome' => 'Nova Variação',
                    'preco_adicional' => 15.00,
                ],
            ],
        ]);

        // Assert
        $this->assertEquals('Produto Atualizado', $produtoAtualizado->nome);
        $this->assertCount(2, $produtoAtualizado->variacoes);
        
        // Verificar variação atualizada
        $variacaoAtualizada = $produtoAtualizado->variacoes->where('id', $variacao1->id)->first();
        $this->assertNotNull($variacaoAtualizada);
        $this->assertEquals('Variação Atualizada', $variacaoAtualizada->nome);
        $this->assertEquals(10.00, $variacaoAtualizada->preco_adicional);
        
        // Verificar nova variação
        $novaVariacao = $produtoAtualizado->variacoes->where('nome', 'Nova Variação')->first();
        $this->assertNotNull($novaVariacao);
        $this->assertEquals(15.00, $novaVariacao->preco_adicional);
    }

    /**
     * Testa remoção de variações ao atualizar produto
     */
    public function test_remove_variacoes_ao_atualizar_produto(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $categoria = Categoria::factory()->create(['tenant_id' => $tenant->id]);
        $this->setCurrentTenant($tenant);

        $produto = Produto::factory()->create([
            'tenant_id' => $tenant->id,
            'categoria_id' => $categoria->id,
        ]);

        $variacao1 = ProdutoVariacao::factory()->create([
            'tenant_id' => $tenant->id,
            'produto_id' => $produto->id,
            'nome' => 'Variação 1',
        ]);

        $variacao2 = ProdutoVariacao::factory()->create([
            'tenant_id' => $tenant->id,
            'produto_id' => $produto->id,
            'nome' => 'Variação 2',
        ]);

        // Act - Atualizar removendo uma variação
        $produtoAtualizado = $this->service->update($produto, [
            'variacoes' => [
                [
                    'id' => $variacao1->id,
                    'nome' => 'Variação 1',
                ],
                // Variação 2 não está na lista, deve ser removida
            ],
        ]);

        // Assert
        $this->assertCount(1, $produtoAtualizado->variacoes);
        $this->assertEquals($variacao1->id, $produtoAtualizado->variacoes->first()->id);
        
        // Verificar que variação 2 foi removida (soft delete)
        $this->assertSoftDeleted('produto_variacoes', ['id' => $variacao2->id]);
    }

    /**
     * Testa isolamento multitenant de variações
     */
    public function test_variacoes_isoladas_por_tenant(): void
    {
        // Arrange
        $tenant1 = $this->createTenant();
        $tenant2 = $this->createTenant();
        $categoria1 = Categoria::factory()->create(['tenant_id' => $tenant1->id]);
        $categoria2 = Categoria::factory()->create(['tenant_id' => $tenant2->id]);
        
        $this->setCurrentTenant($tenant1);
        $produto1 = Produto::factory()->create([
            'tenant_id' => $tenant1->id,
            'categoria_id' => $categoria1->id,
        ]);
        
        $variacao1 = ProdutoVariacao::factory()->create([
            'tenant_id' => $tenant1->id,
            'produto_id' => $produto1->id,
        ]);

        $this->setCurrentTenant($tenant2);
        $produto2 = Produto::factory()->create([
            'tenant_id' => $tenant2->id,
            'categoria_id' => $categoria2->id,
        ]);
        
        $variacao2 = ProdutoVariacao::factory()->create([
            'tenant_id' => $tenant2->id,
            'produto_id' => $produto2->id,
        ]);

        // Act - Buscar variações do tenant1 usando forCurrentTenant
        $this->setCurrentTenant($tenant1);
        $variacoes = ProdutoVariacao::forCurrentTenant()->get();

        // Assert
        $this->assertCount(1, $variacoes);
        $this->assertEquals($variacao1->id, $variacoes->first()->id);
        $this->assertEquals($tenant1->id, $variacoes->first()->tenant_id);
        
        // Verificar que variação do tenant2 não é acessível
        $this->setCurrentTenant($tenant2);
        $variacoes2 = ProdutoVariacao::forCurrentTenant()->get();
        $this->assertCount(1, $variacoes2);
        $this->assertEquals($variacao2->id, $variacoes2->first()->id);
    }
}

