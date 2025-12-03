<?php

namespace App\Core\Services;

use App\Models\EstoqueMovimentacao;
use App\Models\EstoqueReserva;
use App\Models\Inventario;
use App\Models\InventarioItem;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EstoqueService
{
    /**
     * Lista produtos com informações de estoque
     * 
     * @param array $filters Filtros para aplicar
     * @param int $perPage Itens por página
     * @return LengthAwarePaginator
     */
    public function listarProdutos(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Produto::forCurrentTenant()
            ->where('controla_estoque', true);

        // Filtro de busca
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nome', 'like', "%{$search}%")
                  ->orWhere('codigo', 'like', "%{$search}%")
                  ->orWhere('codigo_barras', 'like', "%{$search}%");
            });
        }

        // Filtro de estoque baixo
        if (isset($filters['estoque_baixo']) && $filters['estoque_baixo']) {
            $query->estoqueBaixo();
        }

        // Ordenação
        $sortField = $filters['sort_field'] ?? 'nome';
        $sortDirection = $filters['sort_direction'] ?? 'asc';
        $query->orderBy($sortField, $sortDirection);

        return $query->paginate($perPage);
    }

    /**
     * Registra uma movimentação de estoque
     * 
     * @param array $data Dados da movimentação
     * @return EstoqueMovimentacao
     */
    public function registrarMovimentacao(array $data): EstoqueMovimentacao
    {
        DB::beginTransaction();
        
        try {
            $produto = Produto::forCurrentTenant()->findOrFail($data['produto_id']);
            
            if (!$produto->controla_estoque) {
                throw new \Exception('Este produto não controla estoque.');
            }

            $estoqueAnterior = $produto->estoque_atual;
            
            // Calcular novo estoque baseado no tipo
            $novaQuantidade = $this->calcularNovaQuantidade(
                $estoqueAnterior,
                $data['quantidade'],
                $data['tipo']
            );

            // Validar estoque negativo
            if ($novaQuantidade < 0) {
                throw new \Exception('Estoque insuficiente. Estoque atual: ' . $estoqueAnterior);
            }

            // Criar movimentação
            $movimentacao = EstoqueMovimentacao::create([
                'tenant_id' => $data['tenant_id'] ?? \App\Core\Services\TenantService::getCurrentTenantId(),
                'produto_id' => $produto->id,
                'usuario_id' => $data['usuario_id'] ?? auth()->id(),
                'tipo' => $data['tipo'],
                'quantidade' => $data['quantidade'],
                'valor_unitario' => $data['valor_unitario'] ?? null,
                'origem' => $data['origem'] ?? null,
                'origem_id' => $data['origem_id'] ?? null,
                'destino' => $data['destino'] ?? null,
                'destino_id' => $data['destino_id'] ?? null,
                'estoque_anterior' => $estoqueAnterior,
                'estoque_posterior' => $novaQuantidade,
                'observacoes' => $data['observacoes'] ?? null,
            ]);

            // Atualizar estoque do produto
            $produto->update(['estoque_atual' => $novaQuantidade]);

            DB::commit();

            Log::info('Movimentação de estoque registrada', [
                'movimentacao_id' => $movimentacao->id,
                'produto_id' => $produto->id,
                'tipo' => $data['tipo'],
                'quantidade' => $data['quantidade'],
            ]);

            return $movimentacao;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erro ao registrar movimentação de estoque', [
                'data' => $data,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Calcula a nova quantidade de estoque baseado no tipo de movimentação
     */
    private function calcularNovaQuantidade(float $atual, float $quantidade, string $tipo): float
    {
        return match($tipo) {
            EstoqueMovimentacao::TIPO_ENTRADA,
            EstoqueMovimentacao::TIPO_TRANSFERENCIA_ENTRADA => $atual + $quantidade,
            
            EstoqueMovimentacao::TIPO_SAIDA,
            EstoqueMovimentacao::TIPO_TRANSFERENCIA_SAIDA,
            EstoqueMovimentacao::TIPO_PERDA,
            EstoqueMovimentacao::TIPO_QUEBRA => $atual - $quantidade,
            
            EstoqueMovimentacao::TIPO_AJUSTE => $quantidade, // Ajuste define o valor absoluto
            
            default => throw new \Exception("Tipo de movimentação inválido: {$tipo}"),
        };
    }

    /**
     * Lista movimentações de estoque
     * 
     * @param array $filters Filtros
     * @param int $perPage Itens por página
     * @return LengthAwarePaginator
     */
    public function listarMovimentacoes(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = EstoqueMovimentacao::forCurrentTenant()
            ->with(['produto', 'usuario']);

        // Filtro por produto
        if (!empty($filters['produto_id'])) {
            $query->where('produto_id', $filters['produto_id']);
        }

        // Filtro por tipo
        if (!empty($filters['tipo'])) {
            $query->where('tipo', $filters['tipo']);
        }

        // Filtro por data
        if (!empty($filters['data_inicio'])) {
            $query->whereDate('created_at', '>=', $filters['data_inicio']);
        }
        if (!empty($filters['data_fim'])) {
            $query->whereDate('created_at', '<=', $filters['data_fim']);
        }

        $query->orderBy('created_at', 'desc');

        return $query->paginate($perPage);
    }

    /**
     * Cria uma reserva de estoque
     * 
     * @param array $data Dados da reserva
     * @return EstoqueReserva
     */
    public function criarReserva(array $data): EstoqueReserva
    {
        DB::beginTransaction();
        
        try {
            $produto = Produto::forCurrentTenant()->findOrFail($data['produto_id']);
            
            if (!$produto->controla_estoque) {
                throw new \Exception('Este produto não controla estoque.');
            }

            // Verificar estoque disponível
            $estoqueDisponivel = $this->calcularEstoqueDisponivel($produto);
            
            if ($estoqueDisponivel < $data['quantidade']) {
                throw new \Exception("Estoque disponível insuficiente. Disponível: {$estoqueDisponivel}");
            }

            $reserva = EstoqueReserva::create([
                'tenant_id' => $data['tenant_id'] ?? \App\Core\Services\TenantService::getCurrentTenantId(),
                'produto_id' => $produto->id,
                'origem_tipo' => $data['origem_tipo'],
                'origem_id' => $data['origem_id'],
                'quantidade' => $data['quantidade'],
                'status' => EstoqueReserva::STATUS_ATIVA,
                'validade' => $data['validade'] ?? null,
                'observacoes' => $data['observacoes'] ?? null,
            ]);

            DB::commit();

            Log::info('Reserva de estoque criada', [
                'reserva_id' => $reserva->id,
                'produto_id' => $produto->id,
                'quantidade' => $data['quantidade'],
            ]);

            return $reserva;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erro ao criar reserva de estoque', [
                'data' => $data,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Confirma uma reserva (deduz estoque físico)
     * 
     * @param EstoqueReserva $reserva
     * @return void
     */
    public function confirmarReserva(EstoqueReserva $reserva): void
    {
        if ($reserva->status !== EstoqueReserva::STATUS_ATIVA) {
            throw new \Exception('Apenas reservas ativas podem ser confirmadas.');
        }

        DB::beginTransaction();
        
        try {
            $produto = $reserva->produto;
            
            if ($produto->estoque_atual < $reserva->quantidade) {
                throw new \Exception('Estoque físico insuficiente para confirmar reserva.');
            }

            // Registrar movimentação de saída
            $this->registrarMovimentacao([
                'produto_id' => $produto->id,
                'tipo' => EstoqueMovimentacao::TIPO_SAIDA,
                'quantidade' => $reserva->quantidade,
                'origem' => 'reserva',
                'origem_id' => $reserva->id,
                'observacoes' => 'Confirmação de reserva #' . $reserva->id,
            ]);

            // Atualizar status da reserva
            $reserva->update(['status' => EstoqueReserva::STATUS_CONFIRMADA]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Cancela uma reserva
     * 
     * @param EstoqueReserva $reserva
     * @return void
     */
    public function cancelarReserva(EstoqueReserva $reserva): void
    {
        if ($reserva->status !== EstoqueReserva::STATUS_ATIVA) {
            throw new \Exception('Apenas reservas ativas podem ser canceladas.');
        }

        $reserva->update(['status' => EstoqueReserva::STATUS_CANCELADA]);

        Log::info('Reserva de estoque cancelada', [
            'reserva_id' => $reserva->id,
        ]);
    }

    /**
     * Calcula o estoque disponível (físico - reservas ativas)
     * 
     * @param Produto $produto
     * @return float
     */
    public function calcularEstoqueDisponivel(Produto $produto): float
    {
        $reservasAtivas = EstoqueReserva::forCurrentTenant()
            ->porProduto($produto->id)
            ->ativas()
            ->sum('quantidade');

        return max(0, $produto->estoque_atual - $reservasAtivas);
    }

    /**
     * Lista produtos com estoque baixo
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function produtosComEstoqueBaixo()
    {
        return Produto::forCurrentTenant()
            ->estoqueBaixo()
            ->get();
    }
}

