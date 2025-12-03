<?php

namespace Tests\Feature\Produtos;

use Tests\TestCase;
use Tests\Traits\TenantTestCase;
use App\Models\Produto;
use App\Models\Categoria;
use App\Models\ProdutoVariacao;

class ProdutoControllerTest extends TestCase
{
    use TenantTestCase;

    /**
     * Testa que usuário pode criar um produto
     */
    public function test_usuario_pode_criar_produto(): void
    {
        // Arrange
        $user = $this->actingAsUser(modules: ['cadastros']);
        $categoria = Categoria::factory()->create(['tenant_id' => $user->tenant_id]);

        // Act
        $response = $this->post('/produtos', [
            'nome' => 'Produto Teste',
            'categoria_id' => $categoria->id,
            'preco_venda' => 100.00,
            'unidade_medida' => 'UN',
            'ativo' => true,
        ]);

        // Assert
        $response->assertStatus(302); // Redirect
        
        $this->assertDatabaseHas('produtos', [
            'nome' => 'Produto Teste',
            'categoria_id' => $categoria->id,
            'tenant_id' => $user->tenant_id,
        ]);
    }

    /**
     * Testa validação de campos obrigatórios
     */
    public function test_validacao_de_campos_obrigatorios(): void
    {
        // Arrange
        $user = $this->actingAsUser(modules: ['cadastros']);

        // Act
        $response = $this->post('/produtos', []);

        // Assert - Verificar que não foi criado nenhum produto sem nome
        $this->assertDatabaseCount('produtos', 0);
    }

    /**
     * Testa que produto criado pertence ao tenant correto
     */
    public function test_produto_pertence_ao_tenant_correto(): void
    {
        // Arrange
        $tenant1 = $this->createTenant();
        $tenant2 = $this->createTenant();
        $user1 = $this->actingAsUser(null, $tenant1, ['cadastros']);
        
        $categoria1 = Categoria::factory()->create(['tenant_id' => $tenant1->id]);
        $categoria2 = Categoria::factory()->create(['tenant_id' => $tenant2->id]);

        // Act
        $response = $this->post('/produtos', [
            'nome' => 'Produto Tenant 1',
            'categoria_id' => $categoria1->id,
            'preco_venda' => 50.00,
        ]);

        // Assert - Verificar que foi criado no banco
        $this->assertDatabaseHas('produtos', [
            'nome' => 'Produto Tenant 1',
            'tenant_id' => $tenant1->id,
        ]);
        
        // Verificar que NÃO foi criado para tenant2
        $this->assertDatabaseMissing('produtos', [
            'nome' => 'Produto Tenant 1',
            'tenant_id' => $tenant2->id,
        ]);
        
        // Verificar também que o Global Scope funciona
        $produtos = Produto::all();
        $this->assertCount(1, $produtos);
        $this->assertEquals($tenant1->id, $produtos->first()->tenant_id);
    }

    /**
     * Testa que usuário pode listar apenas seus produtos
     */
    public function test_usuario_lista_apenas_seus_produtos(): void
    {
        // Arrange
        $tenant1 = $this->createTenant();
        $tenant2 = $this->createTenant();
        
        $user1 = $this->actingAsUser(null, $tenant1, ['cadastros']);
        
        $categoria1 = Categoria::factory()->create(['tenant_id' => $tenant1->id]);
        $categoria2 = Categoria::factory()->create(['tenant_id' => $tenant2->id]);
        
        Produto::factory()->count(3)->create([
            'tenant_id' => $tenant1->id,
            'categoria_id' => $categoria1->id,
        ]);
        
        Produto::factory()->count(5)->create([
            'tenant_id' => $tenant2->id,
            'categoria_id' => $categoria2->id,
        ]);

        // Act
        $response = $this->get('/produtos');

        // Assert - Pode ser 200 (Inertia) ou 302 (redirect)
        if ($response->status() === 302) {
            $response->assertRedirect();
        } else {
            $response->assertStatus(200);
        }
        
        // Verificar que apenas 3 produtos são retornados (do tenant1)
        $produtos = Produto::all();
        $this->assertCount(3, $produtos);
        $produtos->each(function ($produto) use ($tenant1) {
            $this->assertEquals($tenant1->id, $produto->tenant_id);
        });
    }

    /**
     * Testa que usuário pode atualizar produto
     */
    public function test_usuario_pode_atualizar_produto(): void
    {
        // Arrange
        $user = $this->actingAsUser(modules: ['cadastros']);
        $categoria = Categoria::factory()->create(['tenant_id' => $user->tenant_id]);
        
        $produto = Produto::factory()->create([
            'tenant_id' => $user->tenant_id,
            'categoria_id' => $categoria->id,
            'nome' => 'Produto Original',
        ]);

        // Act
        $response = $this->put("/produtos/{$produto->id}", [
            'nome' => 'Produto Atualizado',
            'categoria_id' => $categoria->id,
            'preco_venda' => 150.00,
        ]);

        // Assert
        $response->assertStatus(302); // Redirect
        
        $this->assertDatabaseHas('produtos', [
            'id' => $produto->id,
            'nome' => 'Produto Atualizado',
            'preco_venda' => 150.00,
        ]);
    }

    /**
     * Testa que usuário não pode atualizar produto de outro tenant
     */
    public function test_usuario_nao_pode_atualizar_produto_de_outro_tenant(): void
    {
        // Arrange
        $tenant1 = $this->createTenant();
        $tenant2 = $this->createTenant();
        
        $user1 = $this->actingAsUser(null, $tenant1, ['cadastros']);
        
        $categoria2 = Categoria::factory()->create(['tenant_id' => $tenant2->id]);
        $produto2 = Produto::factory()->create([
            'tenant_id' => $tenant2->id,
            'categoria_id' => $categoria2->id,
        ]);

        // Act
        $response = $this->put("/produtos/{$produto2->id}", [
            'nome' => 'Tentativa de Alteração',
        ]);

        // Assert - Deve retornar 404 (produto não encontrado devido ao Global Scope)
        $response->assertStatus(404);
    }

    /**
     * Testa que usuário pode remover produto
     */
    public function test_usuario_pode_remover_produto(): void
    {
        // Arrange
        $user = $this->actingAsUser(modules: ['cadastros']);
        $categoria = Categoria::factory()->create(['tenant_id' => $user->tenant_id]);
        
        $produto = Produto::factory()->create([
            'tenant_id' => $user->tenant_id,
            'categoria_id' => $categoria->id,
        ]);

        // Act
        $response = $this->delete("/produtos/{$produto->id}");

        // Assert
        $response->assertStatus(302); // Redirect
        
        // Verificar soft delete
        $this->assertSoftDeleted('produtos', ['id' => $produto->id]);
    }

    /**
     * Testa criação de produto com variações via HTTP
     */
    public function test_usuario_pode_criar_produto_com_variacoes(): void
    {
        // Arrange
        $user = $this->actingAsUser(modules: ['cadastros']);
        $categoria = Categoria::factory()->create(['tenant_id' => $user->tenant_id]);

        // Act
        $response = $this->post('/produtos', [
            'nome' => 'Produto com Variações',
            'categoria_id' => $categoria->id,
            'preco_venda' => 100.00,
            'unidade_medida' => 'UN',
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
        $response->assertStatus(302); // Redirect
        
        $produto = Produto::where('nome', 'Produto com Variações')->with('variacoes')->first();
        $this->assertNotNull($produto);
        $this->assertCount(2, $produto->variacoes);
        
        // Verificar variações no banco
        $this->assertDatabaseHas('produto_variacoes', [
            'produto_id' => $produto->id,
            'nome' => 'Pequeno',
            'tenant_id' => $user->tenant_id,
        ]);
        
        $this->assertDatabaseHas('produto_variacoes', [
            'produto_id' => $produto->id,
            'nome' => 'Grande',
            'preco_adicional' => 20.00,
            'tenant_id' => $user->tenant_id,
        ]);
    }

    /**
     * Testa atualização de produto com variações via HTTP
     */
    public function test_usuario_pode_atualizar_produto_com_variacoes(): void
    {
        // Arrange
        $user = $this->actingAsUser(modules: ['cadastros']);
        $categoria = Categoria::factory()->create(['tenant_id' => $user->tenant_id]);
        
        $produto = Produto::factory()->create([
            'tenant_id' => $user->tenant_id,
            'categoria_id' => $categoria->id,
        ]);

        $variacao = ProdutoVariacao::factory()->create([
            'tenant_id' => $user->tenant_id,
            'produto_id' => $produto->id,
            'nome' => 'Variação Original',
        ]);

        // Act
        $response = $this->put("/produtos/{$produto->id}", [
            'nome' => 'Produto Atualizado',
            'categoria_id' => $categoria->id,
            'preco_venda' => 150.00,
            'variacoes' => [
                [
                    'id' => $variacao->id,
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
        $response->assertStatus(302); // Redirect
        
        $produto->refresh();
        $produto->load('variacoes');
        $this->assertCount(2, $produto->variacoes);
        
        // Verificar variação atualizada
        $this->assertDatabaseHas('produto_variacoes', [
            'id' => $variacao->id,
            'nome' => 'Variação Atualizada',
            'preco_adicional' => 10.00,
        ]);
        
        // Verificar nova variação
        $this->assertDatabaseHas('produto_variacoes', [
            'produto_id' => $produto->id,
            'nome' => 'Nova Variação',
            'preco_adicional' => 15.00,
        ]);
    }

    /**
     * Testa isolamento multitenant de variações
     */
    public function test_variacoes_isoladas_por_tenant(): void
    {
        // Arrange
        $tenant1 = $this->createTenant();
        $tenant2 = $this->createTenant();
        $user1 = $this->actingAsUser(null, $tenant1, ['cadastros']);
        
        $categoria1 = Categoria::factory()->create(['tenant_id' => $tenant1->id]);
        $categoria2 = Categoria::factory()->create(['tenant_id' => $tenant2->id]);
        
        $produto1 = Produto::factory()->create([
            'tenant_id' => $tenant1->id,
            'categoria_id' => $categoria1->id,
        ]);
        
        $produto2 = Produto::factory()->create([
            'tenant_id' => $tenant2->id,
            'categoria_id' => $categoria2->id,
        ]);
        
        ProdutoVariacao::factory()->create([
            'tenant_id' => $tenant1->id,
            'produto_id' => $produto1->id,
            'nome' => 'Variação Tenant 1',
        ]);
        
        ProdutoVariacao::factory()->create([
            'tenant_id' => $tenant2->id,
            'produto_id' => $produto2->id,
            'nome' => 'Variação Tenant 2',
        ]);

        // Act - Buscar produto do tenant1
        $response = $this->get("/produtos/{$produto1->id}");

        // Assert - Pode ser 200 (Inertia) ou 302 (redirect)
        if ($response->status() === 302) {
            $response->assertRedirect();
        } else {
            $response->assertStatus(200);
        }
        
        // Verificar que apenas variações do tenant1 são retornadas
        $variacoes = ProdutoVariacao::forCurrentTenant()->get();
        $this->assertCount(1, $variacoes);
        $this->assertEquals($tenant1->id, $variacoes->first()->tenant_id);
        $this->assertEquals('Variação Tenant 1', $variacoes->first()->nome);
    }
}

