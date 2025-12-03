<?php

namespace App\Core\Services;

use App\Models\Produto;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

class ProdutoService
{
    /**
     * Lista todos os produtos do tenant atual com paginação
     * 
     * @param array $filters Filtros para aplicar (search, ativo, categoria_id)
     * @param int $perPage Itens por página
     * @return LengthAwarePaginator
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        // Aplicar filtro de tenant atual usando o scope do trait
        $query = Produto::forCurrentTenant()->with('categoria');

        // Aplicar filtro de busca (nome, código, código de barras)
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->porNomeOuCodigo($search);
        }

        // Aplicar filtro de status ativo
        if (isset($filters['ativo'])) {
            $query->where('ativo', filter_var($filters['ativo'], FILTER_VALIDATE_BOOLEAN));
        }

        // Aplicar filtro de categoria
        if (!empty($filters['categoria_id'])) {
            $query->porCategoria($filters['categoria_id']);
        }

        // Aplicar filtro de estoque baixo
        if (!empty($filters['estoque_baixo'])) {
            $query->estoqueBaixo();
        }

        // Ordenação padrão
        $sortField = $filters['sort_field'] ?? 'nome';
        $sortDirection = $filters['sort_direction'] ?? 'asc';
        
        $query->orderBy($sortField, $sortDirection);

        return $query->paginate($perPage);
    }

    /**
     * Busca um produto específico por ID
     * 
     * @param int $id ID do produto
     * @return Produto|null
     */
    public function find(int $id): ?Produto
    {
        // Buscar apenas se pertencer ao tenant atual
        return Produto::forCurrentTenant()
            ->with(['categoria', 'variacoes', 'imagens'])
            ->find($id);
    }

    /**
     * Cria um novo produto
     * 
     * @param array $data Dados do produto
     * @return Produto
     */
    public function create(array $data): Produto
    {
        try {
            // Limpar código de barras (remover espaços)
            if (!empty($data['codigo_barras'])) {
                $data['codigo_barras'] = preg_replace('/\s+/', '', $data['codigo_barras']);
            }

            // Limpar NCM (remover espaços e caracteres especiais)
            if (!empty($data['ncm'])) {
                $data['ncm'] = preg_replace('/[^0-9]/', '', $data['ncm']);
            }

            // Limpar CEST (remover espaços e caracteres especiais)
            if (!empty($data['cest'])) {
                $data['cest'] = preg_replace('/[^0-9]/', '', $data['cest']);
            }

            // Limpar CFOP (remover espaços e caracteres especiais)
            if (!empty($data['cfop'])) {
                $data['cfop'] = preg_replace('/[^0-9]/', '', $data['cfop']);
            }

            // Garantir valores padrão
            if (!isset($data['ativo'])) {
                $data['ativo'] = true;
            }

            if (!isset($data['controla_estoque'])) {
                $data['controla_estoque'] = true;
            }

            if (!isset($data['tributado'])) {
                $data['tributado'] = true;
            }

            if (!isset($data['origem'])) {
                $data['origem'] = 0;
            }

            if (!isset($data['unidade_medida'])) {
                $data['unidade_medida'] = 'UN';
            }

            if (!isset($data['tipo_produto'])) {
                $data['tipo_produto'] = 'PRODUTO';
            }

            // Separar variações dos dados do produto
            $variacoes = $data['variacoes'] ?? [];
            unset($data['variacoes']);

            $produto = Produto::create($data);

            // Criar variações se houver
            if (!empty($variacoes)) {
                foreach ($variacoes as $variacaoData) {
                    $produto->variacoes()->create($variacaoData);
                }
            }

            Log::info('Produto criado com sucesso', [
                'produto_id' => $produto->id,
                'tenant_id' => $produto->tenant_id,
            ]);

            return $produto->load(['categoria', 'variacoes', 'imagens']);
        } catch (\Exception $e) {
            Log::error('Erro ao criar produto', [
                'data' => $data,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Atualiza um produto existente
     * 
     * @param Produto $produto Produto a ser atualizado
     * @param array $data Dados para atualizar
     * @return Produto
     */
    public function update(Produto $produto, array $data): Produto
    {
        try {
            // Limpar código de barras (remover espaços)
            if (!empty($data['codigo_barras'])) {
                $data['codigo_barras'] = preg_replace('/\s+/', '', $data['codigo_barras']);
            }

            // Limpar NCM (remover espaços e caracteres especiais)
            if (!empty($data['ncm'])) {
                $data['ncm'] = preg_replace('/[^0-9]/', '', $data['ncm']);
            }

            // Limpar CEST (remover espaços e caracteres especiais)
            if (!empty($data['cest'])) {
                $data['cest'] = preg_replace('/[^0-9]/', '', $data['cest']);
            }

            // Limpar CFOP (remover espaços e caracteres especiais)
            if (!empty($data['cfop'])) {
                $data['cfop'] = preg_replace('/[^0-9]/', '', $data['cfop']);
            }

            // Separar variações dos dados do produto
            $variacoes = $data['variacoes'] ?? null;
            unset($data['variacoes']);

            $produto->update($data);

            // Atualizar variações se fornecidas
            if ($variacoes !== null) {
                // IDs das variações que devem ser mantidas
                $variacoesIds = collect($variacoes)->pluck('id')->filter()->toArray();
                
                // Remover variações que não estão mais na lista
                $produto->variacoes()->whereNotIn('id', $variacoesIds)->delete();
                
                // Atualizar ou criar variações
                foreach ($variacoes as $variacaoData) {
                    if (isset($variacaoData['id']) && $variacaoData['id']) {
                        // Atualizar variação existente
                        $produto->variacoes()->where('id', $variacaoData['id'])->update($variacaoData);
                    } else {
                        // Criar nova variação
                        unset($variacaoData['id']);
                        $produto->variacoes()->create($variacaoData);
                    }
                }
            }

            Log::info('Produto atualizado com sucesso', [
                'produto_id' => $produto->id,
                'tenant_id' => $produto->tenant_id,
            ]);

            return $produto->fresh(['categoria', 'variacoes', 'imagens']);
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar produto', [
                'produto_id' => $produto->id,
                'data' => $data,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Remove um produto (soft delete)
     * 
     * @param Produto $produto Produto a ser removido
     * @return bool
     */
    public function delete(Produto $produto): bool
    {
        try {
            $produtoId = $produto->id;
            $tenantId = $produto->tenant_id;

            $produto->delete();

            Log::info('Produto removido com sucesso', [
                'produto_id' => $produtoId,
                'tenant_id' => $tenantId,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Erro ao remover produto', [
                'produto_id' => $produto->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}

