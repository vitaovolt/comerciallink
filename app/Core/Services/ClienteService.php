<?php

namespace App\Core\Services;

use App\Models\Cliente;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

class ClienteService
{
    /**
     * Lista todos os clientes do tenant atual com paginação
     * 
     * @param array $filters Filtros para aplicar (search, ativo)
     * @param int $perPage Itens por página
     * @return LengthAwarePaginator
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        // Aplicar filtro de tenant atual usando o scope do trait
        $query = Cliente::forCurrentTenant();

        // Aplicar filtro de busca (nome, email, telefone, CPF)
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nome', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telefone', 'like', "%{$search}%")
                  ->orWhere('cpf', 'like', "%{$search}%");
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
     * Busca um cliente específico por ID
     * 
     * @param int $id ID do cliente
     * @return Cliente|null
     */
    public function find(int $id): ?Cliente
    {
        // Buscar apenas se pertencer ao tenant atual
        return Cliente::forCurrentTenant()->find($id);
    }

    /**
     * Cria um novo cliente
     * 
     * @param array $data Dados do cliente
     * @return Cliente
     */
    public function create(array $data): Cliente
    {
        try {
            // Limpar CPF (remover pontos e traços)
            if (!empty($data['cpf'])) {
                $data['cpf'] = preg_replace('/[^0-9]/', '', $data['cpf']);
            }

            // Limpar CEP (remover traços)
            if (!empty($data['cep'])) {
                $data['cep'] = preg_replace('/[^0-9]/', '', $data['cep']);
            }

            // Garantir que ativo seja boolean
            if (!isset($data['ativo'])) {
                $data['ativo'] = true;
            }

            $cliente = Cliente::create($data);

            Log::info('Cliente criado com sucesso', [
                'cliente_id' => $cliente->id,
                'tenant_id' => $cliente->tenant_id,
            ]);

            return $cliente;
        } catch (\Exception $e) {
            Log::error('Erro ao criar cliente', [
                'data' => $data,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Atualiza um cliente existente
     * 
     * @param Cliente $cliente Cliente a ser atualizado
     * @param array $data Dados para atualizar
     * @return Cliente
     */
    public function update(Cliente $cliente, array $data): Cliente
    {
        try {
            // Limpar CPF (remover pontos e traços)
            if (!empty($data['cpf'])) {
                $data['cpf'] = preg_replace('/[^0-9]/', '', $data['cpf']);
            }

            // Limpar CEP (remover traços)
            if (!empty($data['cep'])) {
                $data['cep'] = preg_replace('/[^0-9]/', '', $data['cep']);
            }

            $cliente->update($data);

            Log::info('Cliente atualizado com sucesso', [
                'cliente_id' => $cliente->id,
                'tenant_id' => $cliente->tenant_id,
            ]);

            return $cliente->fresh();
        } catch (\Exception $e) {
            Log::error('Erro ao atualizar cliente', [
                'cliente_id' => $cliente->id,
                'data' => $data,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Remove um cliente (soft delete)
     * 
     * @param Cliente $cliente Cliente a ser removido
     * @return bool
     */
    public function delete(Cliente $cliente): bool
    {
        try {
            $clienteId = $cliente->id;
            $tenantId = $cliente->tenant_id;

            $cliente->delete();

            Log::info('Cliente removido com sucesso', [
                'cliente_id' => $clienteId,
                'tenant_id' => $tenantId,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Erro ao remover cliente', [
                'cliente_id' => $cliente->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}

