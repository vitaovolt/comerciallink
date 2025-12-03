<?php

namespace Tests\Feature\Categorias;

use Tests\TestCase;
use Tests\Traits\TenantTestCase;
use App\Models\Categoria;
use App\Models\Produto;

class CategoriaControllerTest extends TestCase
{
    use TenantTestCase;

    /**
     * Testa que usuário pode criar uma categoria
     */
    public function test_usuario_pode_criar_categoria(): void
    {
        // Arrange
        $user = $this->actingAsUser(modules: ['cadastros']);

        // Act
        $response = $this->post('/categorias', [
            'nome' => 'Categoria Teste',
            'descricao' => 'Descrição da categoria',
            'ativo' => true,
        ]);

        // Assert
        $response->assertStatus(302); // Redirect
        
        $this->assertDatabaseHas('categorias', [
            'nome' => 'Categoria Teste',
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
        $response = $this->post('/categorias', []);

        // Assert - Verificar que não foi criada nenhuma categoria sem nome
        $this->assertDatabaseCount('categorias', 0);
    }

    /**
     * Testa que categoria criada pertence ao tenant correto
     */
    public function test_categoria_pertence_ao_tenant_correto(): void
    {
        // Arrange
        $tenant1 = $this->createTenant();
        $tenant2 = $this->createTenant();
        $user1 = $this->actingAsUser(null, $tenant1, ['cadastros']);

        // Act
        $response = $this->post('/categorias', [
            'nome' => 'Categoria Tenant 1',
            'descricao' => 'Descrição',
        ]);

        // Assert - Verificar que foi criada no banco
        $this->assertDatabaseHas('categorias', [
            'nome' => 'Categoria Tenant 1',
            'tenant_id' => $tenant1->id,
        ]);
        
        // Verificar que NÃO foi criada para tenant2
        $this->assertDatabaseMissing('categorias', [
            'nome' => 'Categoria Tenant 1',
            'tenant_id' => $tenant2->id,
        ]);
        
        // Verificar também que o Global Scope funciona
        $categorias = Categoria::all();
        $this->assertCount(1, $categorias);
        $this->assertEquals($tenant1->id, $categorias->first()->tenant_id);
    }

    /**
     * Testa que usuário pode listar apenas suas categorias
     */
    public function test_usuario_lista_apenas_suas_categorias(): void
    {
        // Arrange
        $tenant1 = $this->createTenant();
        $tenant2 = $this->createTenant();
        
        $user1 = $this->actingAsUser(null, $tenant1, ['cadastros']);
        
        Categoria::factory()->count(3)->create([
            'tenant_id' => $tenant1->id,
        ]);
        
        Categoria::factory()->count(5)->create([
            'tenant_id' => $tenant2->id,
        ]);

        // Act
        $response = $this->get('/categorias');

        // Assert - Pode ser 200 (Inertia) ou 302 (redirect)
        if ($response->status() === 302) {
            $response->assertRedirect();
        } else {
            $response->assertStatus(200);
        }
        
        // Verificar que apenas 3 categorias são retornadas (do tenant1)
        $categorias = Categoria::all();
        $this->assertCount(3, $categorias);
        $categorias->each(function ($categoria) use ($tenant1) {
            $this->assertEquals($tenant1->id, $categoria->tenant_id);
        });
    }

    /**
     * Testa que usuário pode criar subcategoria
     */
    public function test_usuario_pode_criar_subcategoria(): void
    {
        // Arrange
        $user = $this->actingAsUser(modules: ['cadastros']);
        $categoriaPai = Categoria::factory()->create([
            'tenant_id' => $user->tenant_id,
            'parent_id' => null,
        ]);

        // Act
        $response = $this->post('/categorias', [
            'nome' => 'Subcategoria Teste',
            'parent_id' => $categoriaPai->id,
        ]);

        // Assert
        $response->assertStatus(302); // Redirect
        
        $this->assertDatabaseHas('categorias', [
            'nome' => 'Subcategoria Teste',
            'parent_id' => $categoriaPai->id,
            'tenant_id' => $user->tenant_id,
        ]);
    }

    /**
     * Testa que usuário pode atualizar categoria
     */
    public function test_usuario_pode_atualizar_categoria(): void
    {
        // Arrange
        $user = $this->actingAsUser(modules: ['cadastros']);
        
        $categoria = Categoria::factory()->create([
            'tenant_id' => $user->tenant_id,
            'nome' => 'Categoria Original',
        ]);

        // Act
        $response = $this->put("/categorias/{$categoria->id}", [
            'nome' => 'Categoria Atualizada',
            'descricao' => 'Nova descrição',
        ]);

        // Assert
        $response->assertStatus(302); // Redirect
        
        $this->assertDatabaseHas('categorias', [
            'id' => $categoria->id,
            'nome' => 'Categoria Atualizada',
            'descricao' => 'Nova descrição',
        ]);
    }

    /**
     * Testa que usuário não pode atualizar categoria de outro tenant
     */
    public function test_usuario_nao_pode_atualizar_categoria_de_outro_tenant(): void
    {
        // Arrange
        $tenant1 = $this->createTenant();
        $tenant2 = $this->createTenant();
        
        $user1 = $this->actingAsUser(null, $tenant1, ['cadastros']);
        
        $categoria2 = Categoria::factory()->create([
            'tenant_id' => $tenant2->id,
        ]);

        // Act
        $response = $this->put("/categorias/{$categoria2->id}", [
            'nome' => 'Tentativa de Alteração',
        ]);

        // Assert - Deve retornar 404 (categoria não encontrada devido ao Global Scope)
        $response->assertStatus(404);
    }

    /**
     * Testa que usuário pode remover categoria
     */
    public function test_usuario_pode_remover_categoria(): void
    {
        // Arrange
        $user = $this->actingAsUser(modules: ['cadastros']);
        
        $categoria = Categoria::factory()->create([
            'tenant_id' => $user->tenant_id,
        ]);

        // Act
        $response = $this->delete("/categorias/{$categoria->id}");

        // Assert
        $response->assertStatus(302); // Redirect
        
        // Verificar soft delete
        $this->assertSoftDeleted('categorias', ['id' => $categoria->id]);
    }

    /**
     * Testa que não permite excluir categoria com produtos associados
     */
    public function test_nao_permitir_excluir_categoria_com_produtos(): void
    {
        // Arrange
        $user = $this->actingAsUser(modules: ['cadastros']);
        
        $categoria = Categoria::factory()->create([
            'tenant_id' => $user->tenant_id,
        ]);

        Produto::factory()->create([
            'tenant_id' => $user->tenant_id,
            'categoria_id' => $categoria->id,
        ]);

        // Act
        $response = $this->delete("/categorias/{$categoria->id}");

        // Assert - Deve retornar redirect com erro
        $response->assertStatus(302);
        $response->assertSessionHas('error');
        
        // Verificar que categoria não foi excluída
        $this->assertDatabaseHas('categorias', [
            'id' => $categoria->id,
        ]);
        $this->assertNotSoftDeleted('categorias', ['id' => $categoria->id]);
    }

    /**
     * Testa que não permite excluir categoria com subcategorias
     */
    public function test_nao_permitir_excluir_categoria_com_subcategorias(): void
    {
        // Arrange
        $user = $this->actingAsUser(modules: ['cadastros']);
        
        $categoriaPai = Categoria::factory()->create([
            'tenant_id' => $user->tenant_id,
        ]);

        Categoria::factory()->create([
            'tenant_id' => $user->tenant_id,
            'parent_id' => $categoriaPai->id,
        ]);

        // Act
        $response = $this->delete("/categorias/{$categoriaPai->id}");

        // Assert - Deve retornar redirect com erro
        $response->assertStatus(302);
        $response->assertSessionHas('error');
        
        // Verificar que categoria não foi excluída
        $this->assertDatabaseHas('categorias', [
            'id' => $categoriaPai->id,
        ]);
        $this->assertNotSoftDeleted('categorias', ['id' => $categoriaPai->id]);
    }

    /**
     * Testa geração automática de slug
     */
    public function test_gera_slug_automaticamente(): void
    {
        // Arrange
        $user = $this->actingAsUser(modules: ['cadastros']);

        // Act
        $response = $this->post('/categorias', [
            'nome' => 'Categoria de Teste',
        ]);

        // Assert
        $response->assertStatus(302);
        
        $this->assertDatabaseHas('categorias', [
            'nome' => 'Categoria de Teste',
            'slug' => 'categoria-de-teste',
        ]);
    }
}

