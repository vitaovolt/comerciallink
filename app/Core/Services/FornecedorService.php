<?php

namespace App\Core\Services;

use App\Models\Fornecedor;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

class FornecedorService
{
    /**
     * Lista todos os fornecedores do tenant atual com paginação
     * 
     * @param array $filters Filtros para aplicar (search, ativo)
     * @param int $perPage Itens por página
     * @return LengthAwarePaginator
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        // Aplicar filtro de tenant atual usando o scope do trait
        $query = Fornecedor::forCurrentTenant();

        // Aplicar filtro de busca (nome, nome_fantasia, email, telefone, CNPJ)
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nome', 'like', "%{$search}%")
                  ->orWhere('nome_fantasia', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telefone', 'like', "%{$search}%")
                  ->orWhere('celular', 'like', "%{$search}%")
                  ->orWhere('cnpj', 'like', "%{$search}%");
            });
        }

        // Aplicar filtro de status ativo
        if (isset($filters['ativo'])) {
            $query->where('ativo', filter_var($filters['ativo'], FILTER_VALIDATE_BOOLEAN));
        }

        // Ordenação padrão
        $sortField = $filters['sort_field'] ?? 'nome';
        $sortDirection = $filters['sort_direction'] ?? 'asc';
        
        $query->orderBy($sortField, $sortDirection);

        return $query->paginate($perPage);
    }

    /**
     * Busca um fornecedor específico por ID
     * 
     * @param int $id ID do fornecedor
     * @return Fornecedor|null
     */
    public function find(int $id): ?Fornecedor
    {
        // Buscar apenas se pertencer ao tenant atual
        return Fornecedor::forCurrentTenant()->find($id);
    }

    /**
     * Cria um novo fornecedor
     * 
     * @param array $data Dados do fornecedor
     * @return Fornecedor
     */
    public function create(array $data): Fornecedor
    {
        try {
            // Limpar CNPJ (remover pontos, traços e barras)
            if (!empty($data['cnpj'])) {
                $data['cnpj'] = preg_replace('/[^0-9]/', '', $data['cnpj']);
            }

            // Limpar CEP (remover traços)
            if (!empty($data['cep'])) {
                $data['cep'] = preg_replace('/[^0-9]/', '', $data['cep']);
            }

            // Garantir que ativo seja boolean
            if (!isset($data['ativo'])) {
                $data['ativo'] = true;
            }

            $fornecedor = Fornecedor::create($data);

            Log::info('Fornecedor criado com sucesso', [
                'fornecedor_id' => $fornecedor->id,
                'tenant_id' => $fornecedor->tenant_id,
            ]);

            return $fornecedor;
        } catch (\Exception $e) {
            Log::error('Erro ao criar fornecedor', [
                'data' => $data,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Atualiza um fornecedor existente
     * 
     * @param Fornecedor $fornecedor Fornecedor a ser atualizado
     * @param array $data Dados para atualizar
     * @return Fornecedor
     */
    public function update(Fornecedor $fornecedor, array $data): Fornecedor
    {
        try {
            // Limpar CNPJ (remover pontos, traços e barras)
            if (!empty($data['cnpj'])) {
                $data['cnpj'] = preg_replace('/[^0-9]/', '', $data['cnpj']);
            }

            // Limpar CEP (remover traços)
            if (!empty($data['cep'])) {
                $data['cep'] = preg_replace('/[^0-9]/', '', $data['cep']);
            }

            $fornecedor->update($data);

            Log::info('Fornecedor atualizado com sucesso', [
                'fornecedor_id' => $fornecedor->id,
                'tenant_id' => $fornecedor->tenant_id,
            ]);

            return $fornecedor->fresh();
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar fornecedor', [
                'fornecedor_id' => $fornecedor->id,
                'data' => $data,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Remove um fornecedor (soft delete)
     * 
     * @param Fornecedor $fornecedor Fornecedor a ser removido
     * @return bool
     */
    public function delete(Fornecedor $fornecedor): bool
    {
        try {
            $fornecedorId = $fornecedor->id;
            $tenantId = $fornecedor->tenant_id;

            $fornecedor->delete();

            Log::info('Fornecedor removido com sucesso', [
                'fornecedor_id' => $fornecedorId,
                'tenant_id' => $tenantId,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Erro ao remover fornecedor', [
                'fornecedor_id' => $fornecedor->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}



