<?php

namespace App\Core\Services;

use App\Models\Categoria;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

class CategoriaService
{
    /**
     * Lista todas as categorias do tenant atual com paginação
     * 
     * @param array $filters Filtros para aplicar (search, ativo, parent_id)
     * @param int $perPage Itens por página
     * @return LengthAwarePaginator
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        // Aplicar filtro de tenant atual usando o scope do trait
        $query = Categoria::forCurrentTenant()->with('parent');

        // Aplicar filtro de busca (nome)
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->porNome($search);
        }

        // Aplicar filtro de status ativo
        if (isset($filters['ativo'])) {
            $query->where('ativo', filter_var($filters['ativo'], FILTER_VALIDATE_BOOLEAN));
        }

        // Aplicar filtro de categoria pai
        if (isset($filters['parent_id'])) {
            if ($filters['parent_id'] === 'null' || $filters['parent_id'] === '') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $filters['parent_id']);
            }
        }

        // Ordenação padrão
        $sortField = $filters['sort_field'] ?? 'ordem';
        $sortDirection = $filters['sort_direction'] ?? 'asc';
        
        $query->orderBy($sortField, $sortDirection);

        return $query->paginate($perPage);
    }

    /**
     * Busca todas as categorias do tenant (sem paginação) - útil para selects
     * 
     * @param bool $apenasAtivas Apenas categorias ativas
     * @param bool $apenasPrincipais Apenas categorias principais (sem pai)
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function all(bool $apenasAtivas = true, bool $apenasPrincipais = false)
    {
        $query = Categoria::forCurrentTenant();

        if ($apenasAtivas) {
            $query->ativo();
        }

        if ($apenasPrincipais) {
            $query->principais();
        }

        return $query->orderBy('ordem')->orderBy('nome')->get();
    }

    /**
     * Busca uma categoria específica por ID
     * 
     * @param int $id ID da categoria
     * @return Categoria|null
     */
    public function find(int $id): ?Categoria
    {
        // Buscar apenas se pertencer ao tenant atual
        return Categoria::forCurrentTenant()
            ->with(['parent', 'children'])
            ->find($id);
    }

    /**
     * Cria um novo categoria
     * 
     * @param array $data Dados da categoria
     * @return Categoria
     */
    public function create(array $data): Categoria
    {
        try {
            // Gerar slug automaticamente se não fornecido
            if (empty($data['slug']) && !empty($data['nome'])) {
                $data['slug'] = $this->gerarSlug($data['nome']);
            }

            // Garantir valores padrão
            if (!isset($data['ativo'])) {
                $data['ativo'] = true;
            }

            if (!isset($data['ordem'])) {
                $data['ordem'] = 0;
            }

            // Se parent_id for vazio, definir como null
            if (isset($data['parent_id']) && $data['parent_id'] === '') {
                $data['parent_id'] = null;
            }

            $categoria = Categoria::create($data);

            Log::info('Categoria criada com sucesso', [
                'categoria_id' => $categoria->id,
                'tenant_id' => $categoria->tenant_id,
            ]);

            return $categoria->load(['parent', 'children']);
        } catch (\Exception $e) {
            Log::error('Erro ao criar categoria', [
                'data' => $data,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Atualiza uma categoria existente
     * 
     * @param Categoria $categoria Categoria a ser atualizada
     * @param array $data Dados para atualizar
     * @return Categoria
     */
    public function update(Categoria $categoria, array $data): Categoria
    {
        try {
            // Gerar slug automaticamente se nome mudou e slug não foi fornecido
            if (!empty($data['nome']) && empty($data['slug'])) {
                $data['slug'] = $this->gerarSlug($data['nome']);
            }

            // Se parent_id for vazio, definir como null
            if (isset($data['parent_id']) && $data['parent_id'] === '') {
                $data['parent_id'] = null;
            }

            // Evitar que categoria seja pai de si mesma
            if (isset($data['parent_id']) && $data['parent_id'] == $categoria->id) {
                throw new \Exception('Uma categoria não pode ser pai de si mesma.');
            }

            $categoria->update($data);

            Log::info('Categoria atualizada com sucesso', [
                'categoria_id' => $categoria->id,
                'tenant_id' => $categoria->tenant_id,
            ]);

            return $categoria->fresh(['parent', 'children']);
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar categoria', [
                'categoria_id' => $categoria->id,
                'data' => $data,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Remove uma categoria (soft delete)
     * 
     * @param Categoria $categoria Categoria a ser removida
     * @return bool
     */
    public function delete(Categoria $categoria): bool
    {
        try {
            // Verificar se tem produtos associados
            if ($categoria->produtos()->count() > 0) {
                throw new \Exception('Não é possível excluir categoria com produtos associados.');
            }

            // Verificar se tem subcategorias
            if ($categoria->children()->count() > 0) {
                throw new \Exception('Não é possível excluir categoria com subcategorias. Exclua as subcategorias primeiro.');
            }

            $categoriaId = $categoria->id;
            $tenantId = $categoria->tenant_id;

            $categoria->delete();

            Log::info('Categoria removida com sucesso', [
                'categoria_id' => $categoriaId,
                'tenant_id' => $tenantId,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Erro ao remover categoria', [
                'categoria_id' => $categoria->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Gera um slug único a partir do nome
     * 
     * @param string $nome Nome da categoria
     * @return string
     */
    private function gerarSlug(string $nome): string
    {
        $slug = \Illuminate\Support\Str::slug($nome);
        $tenantId = \App\Core\Services\TenantService::getCurrentTenantId();
        
        // Verificar se slug já existe
        $count = Categoria::forCurrentTenant()
            ->where('slug', $slug)
            ->count();
        
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }
        
        return $slug;
    }
}



