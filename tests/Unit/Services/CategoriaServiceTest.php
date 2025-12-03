<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use Tests\Traits\TenantTestCase;
use App\Core\Services\CategoriaService;
use App\Models\Categoria;
use App\Models\Produto;

class CategoriaServiceTest extends TestCase
{
    use TenantTestCase;

    protected CategoriaService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new CategoriaService();
    }

    /**
     * Testa criação de categoria
     */
    public function test_cria_categoria_com_sucesso(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $this->setCurrentTenant($tenant);

        // Act
        $categoria = $this->service->create([
            'nome' => 'Categoria Teste',
            'descricao' => 'Descrição da categoria',
        ]);

        // Assert
        $this->assertNotNull($categoria);
        $this->assertEquals('Categoria Teste', $categoria->nome);
        $this->assertEquals($tenant->id, $categoria->tenant_id);
        $this->assertNotNull($categoria->slug);
        $this->assertEquals('categoria-teste', $categoria->slug);
    }

    /**
     * Testa que categoria criada tem tenant_id automaticamente
     */
    public function test_categoria_tem_tenant_id_automatico(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $this->setCurrentTenant($tenant);

        // Act
        $categoria = $this->service->create([
            'nome' => 'Categoria Teste',
        ]);

        // Assert
        $this->assertNotNull($categoria->tenant_id);
        $this->assertEquals($tenant->id, $categoria->tenant_id);
    }

    /**
     * Testa geração automática de slug
     */
    public function test_gera_slug_automaticamente(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $this->setCurrentTenant($tenant);

        // Act
        $categoria = $this->service->create([
            'nome' => 'Categoria de Teste',
        ]);

        // Assert
        $this->assertEquals('categoria-de-teste', $categoria->slug);
    }

    /**
     * Testa criação de subcategoria
     */
    public function test_cria_subcategoria_com_sucesso(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $this->setCurrentTenant($tenant);

        $categoriaPai = Categoria::factory()->create([
            'tenant_id' => $tenant->id,
            'parent_id' => null,
        ]);

        // Act
        $subcategoria = $this->service->create([
            'nome' => 'Subcategoria Teste',
            'parent_id' => $categoriaPai->id,
        ]);

        // Assert
        $this->assertNotNull($subcategoria);
        $this->assertEquals($categoriaPai->id, $subcategoria->parent_id);
        $this->assertNotNull($subcategoria->parent);
        $this->assertEquals($categoriaPai->id, $subcategoria->parent->id);
    }

    /**
     * Testa atualização de categoria
     */
    public function test_atualiza_categoria_com_sucesso(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $this->setCurrentTenant($tenant);

        $categoria = Categoria::factory()->create([
            'tenant_id' => $tenant->id,
            'nome' => 'Categoria Original',
        ]);

        // Act
        $categoriaAtualizada = $this->service->update($categoria, [
            'nome' => 'Categoria Atualizada',
            'descricao' => 'Nova descrição',
        ]);

        // Assert
        $this->assertEquals('Categoria Atualizada', $categoriaAtualizada->nome);
        $this->assertEquals('Nova descrição', $categoriaAtualizada->descricao);
    }

    /**
     * Testa que não permite categoria ser pai de si mesma
     */
    public function test_nao_permitir_categoria_pai_de_si_mesma(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $this->setCurrentTenant($tenant);

        $categoria = Categoria::factory()->create([
            'tenant_id' => $tenant->id,
        ]);

        // Act & Assert
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Uma categoria não pode ser pai de si mesma.');

        $this->service->update($categoria, [
            'parent_id' => $categoria->id,
        ]);
    }

    /**
     * Testa remoção de categoria (soft delete)
     */
    public function test_remove_categoria_com_soft_delete(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $this->setCurrentTenant($tenant);

        $categoria = Categoria::factory()->create([
            'tenant_id' => $tenant->id,
        ]);

        // Act
        $resultado = $this->service->delete($categoria);

        // Assert
        $this->assertTrue($resultado);
        $this->assertSoftDeleted('categorias', ['id' => $categoria->id]);
    }

    /**
     * Testa que não permite excluir categoria com produtos associados
     */
    public function test_nao_permitir_excluir_categoria_com_produtos(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $this->setCurrentTenant($tenant);

        $categoria = Categoria::factory()->create([
            'tenant_id' => $tenant->id,
        ]);

        Produto::factory()->create([
            'tenant_id' => $tenant->id,
            'categoria_id' => $categoria->id,
        ]);

        // Act & Assert
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Não é possível excluir categoria com produtos associados.');

        $this->service->delete($categoria);
    }

    /**
     * Testa que não permite excluir categoria com subcategorias
     */
    public function test_nao_permitir_excluir_categoria_com_subcategorias(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $this->setCurrentTenant($tenant);

        $categoriaPai = Categoria::factory()->create([
            'tenant_id' => $tenant->id,
        ]);

        Categoria::factory()->create([
            'tenant_id' => $tenant->id,
            'parent_id' => $categoriaPai->id,
        ]);

        // Act & Assert
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Não é possível excluir categoria com subcategorias. Exclua as subcategorias primeiro.');

        $this->service->delete($categoriaPai);
    }

    /**
     * Testa listagem de categorias com filtros
     */
    public function test_lista_categorias_com_filtros(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $this->setCurrentTenant($tenant);

        Categoria::factory()->count(3)->create([
            'tenant_id' => $tenant->id,
            'ativo' => true,
        ]);

        Categoria::factory()->count(2)->create([
            'tenant_id' => $tenant->id,
            'ativo' => false,
        ]);

        // Act - Filtrar apenas ativas
        $categorias = $this->service->list(['ativo' => true], 15);

        // Assert
        $this->assertCount(3, $categorias->items());
        $categorias->each(function ($categoria) {
            $this->assertTrue($categoria->ativo);
        });
    }

    /**
     * Testa busca de categoria por ID
     */
    public function test_busca_categoria_por_id(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $this->setCurrentTenant($tenant);

        $categoria = Categoria::factory()->create([
            'tenant_id' => $tenant->id,
        ]);

        // Act
        $categoriaEncontrada = $this->service->find($categoria->id);

        // Assert
        $this->assertNotNull($categoriaEncontrada);
        $this->assertEquals($categoria->id, $categoriaEncontrada->id);
    }

    /**
     * Testa método all() retorna todas as categorias
     */
    public function test_all_retorna_todas_categorias(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $this->setCurrentTenant($tenant);

        Categoria::factory()->count(5)->create([
            'tenant_id' => $tenant->id,
            'ativo' => true,
        ]);

        // Act
        $categorias = $this->service->all(true, false);

        // Assert
        $this->assertCount(5, $categorias);
    }

    /**
     * Testa método all() com apenas categorias principais
     */
    public function test_all_retorna_apenas_categorias_principais(): void
    {
        // Arrange
        $tenant = $this->createTenant();
        $this->setCurrentTenant($tenant);

        $categoriaPai = Categoria::factory()->create([
            'tenant_id' => $tenant->id,
            'parent_id' => null,
        ]);

        Categoria::factory()->count(2)->create([
            'tenant_id' => $tenant->id,
            'parent_id' => $categoriaPai->id,
        ]);

        // Act
        $categorias = $this->service->all(true, true);

        // Assert
        $this->assertCount(1, $categorias);
        $this->assertNull($categorias->first()->parent_id);
    }
}

