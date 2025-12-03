<?php

namespace App\Core\Services;

use App\Models\Produto;
use App\Models\Venda;
use App\Models\VendaItem;
use App\Models\VendaPagamento;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VendaService
{
    protected EstoqueService $estoqueService;

    public function __construct(EstoqueService $estoqueService)
    {
        $this->estoqueService = $estoqueService;
    }

    /**
     * Lista todas as vendas do tenant atual com paginação
     * 
     * @param array $filters Filtros para aplicar
     * @param int $perPage Itens por página
     * @return LengthAwarePaginator
     */
    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Venda::forCurrentTenant()
            ->with(['cliente', 'usuario', 'itens.produto', 'pagamentos']);

        // Filtro por status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filtro por tipo
        if (!empty($filters['tipo'])) {
            $query->where('tipo', $filters['tipo']);
        }

        // Filtro por cliente
        if (!empty($filters['cliente_id'])) {
            $query->where('cliente_id', $filters['cliente_id']);
        }

        // Filtro por data de início
        if (!empty($filters['data_inicio'])) {
            $query->whereDate('created_at', '>=', $filters['data_inicio']);
        }

        // Filtro por data de fim
        if (!empty($filters['data_fim'])) {
            $query->whereDate('created_at', '<=', $filters['data_fim']);
        }

        // Filtro de busca (número da venda ou cliente)
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('id', $search)
                  ->orWhereHas('cliente', function ($q) use ($search) {
                      $q->where('nome', 'like', "%{$search}%");
                  });
            });
        }

        // Ordenação padrão
        $sortField = $filters['sort_field'] ?? 'created_at';
        $sortDirection = $filters['sort_direction'] ?? 'desc';
        
        $query->orderBy($sortField, $sortDirection);

        return $query->paginate($perPage);
    }

    /**
     * Busca uma venda específica por ID
     * 
     * @param int $id ID da venda
     * @return Venda|null
     */
    public function find(int $id): ?Venda
    {
        return Venda::forCurrentTenant()
            ->with(['cliente', 'usuario', 'itens.produto', 'pagamentos'])
            ->find($id);
    }

    /**
     * Cria uma nova venda
     * 
     * @param array $data Dados da venda
     * @return Venda
     */
    public function create(array $data): Venda
    {
        DB::beginTransaction();
        
        try {
            // Validar itens e estoque
            $itens = $data['itens'] ?? [];
            if (empty($itens)) {
                throw new \Exception('A venda deve ter pelo menos um item.');
            }

            $this->validarItensEEstoque($itens);

            // Calcular totais
            $subtotal = $this->calcularSubtotal($itens);
            $desconto = $data['desconto'] ?? 0;
            $taxaEntrega = $data['taxa_entrega'] ?? 0;
            $total = $subtotal - $desconto + $taxaEntrega;

            // Criar venda
            $venda = Venda::create([
                'tenant_id' => TenantService::getCurrentTenantId(),
                'usuario_id' => auth()->id(),
                'cliente_id' => $data['cliente_id'] ?? null,
                'tipo' => $data['tipo'] ?? Venda::TIPO_BALCAO,
                'status' => Venda::STATUS_PENDENTE,
                'subtotal' => $subtotal,
                'desconto' => $desconto,
                'taxa_entrega' => $taxaEntrega,
                'total' => $total,
                'observacoes' => $data['observacoes'] ?? null,
            ]);

            // Criar itens da venda
            foreach ($itens as $item) {
                $produto = Produto::forCurrentTenant()->findOrFail($item['produto_id']);
                
                $precoUnitario = $item['preco_unitario'] ?? $produto->preco_atual;
                $quantidade = $item['quantidade'] ?? 1;
                $descontoItem = $item['desconto'] ?? 0;
                $subtotalItem = ($precoUnitario * $quantidade) - $descontoItem;

                VendaItem::create([
                    'tenant_id' => $venda->tenant_id,
                    'venda_id' => $venda->id,
                    'produto_id' => $produto->id,
                    'produto_nome' => $produto->nome,
                    'produto_codigo' => $produto->codigo,
                    'quantidade' => $quantidade,
                    'preco_unitario' => $precoUnitario,
                    'desconto' => $descontoItem,
                    'subtotal' => $subtotalItem,
                    'observacoes' => $item['observacoes'] ?? null,
                ]);
            }

            // Criar pagamentos
            if (!empty($data['pagamentos'])) {
                foreach ($data['pagamentos'] as $pagamento) {
                    $this->adicionarPagamento($venda, $pagamento);
                }
            }

            DB::commit();

            Log::info('Venda criada com sucesso', [
                'venda_id' => $venda->id,
                'tenant_id' => $venda->tenant_id,
                'total' => $venda->total,
            ]);

            return $venda->fresh(['cliente', 'usuario', 'itens.produto', 'pagamentos']);
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Erro ao criar venda', [
                'data' => $data,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Finaliza uma venda e atualiza o estoque
     * 
     * @param Venda $venda
     * @return Venda
     */
    public function finalizar(Venda $venda): Venda
    {
        if ($venda->isFinalizada()) {
            throw new \Exception('Esta venda já está finalizada.');
        }

        if ($venda->isCancelada()) {
            throw new \Exception('Não é possível finalizar uma venda cancelada.');
        }

        DB::beginTransaction();
        
        try {
            // Atualizar estoque para cada item
            foreach ($venda->itens as $item) {
                $produto = $item->produto;
                
                if ($produto && $produto->controla_estoque) {
                    // Validar estoque novamente antes de finalizar
                    if (!$produto->temEstoque($item->quantidade)) {
                        throw new \Exception("Produto '{$produto->nome}' não possui estoque suficiente. Disponível: {$produto->estoque_atual}");
                    }

                    // Registrar saída de estoque
                    $this->estoqueService->registrarMovimentacao([
                        'produto_id' => $produto->id,
                        'tipo' => \App\Models\EstoqueMovimentacao::TIPO_SAIDA,
                        'quantidade' => $item->quantidade,
                        'valor_unitario' => $item->preco_unitario,
                        'origem' => 'venda',
                        'origem_id' => $venda->id,
                        'observacoes' => "Saída por venda #{$venda->id}",
                    ]);
                }
            }

            // Atualizar status da venda
            $venda->update([
                'status' => Venda::STATUS_FINALIZADA,
            ]);

            DB::commit();

            Log::info('Venda finalizada com sucesso', [
                'venda_id' => $venda->id,
            ]);

            return $venda->fresh(['cliente', 'usuario', 'itens.produto', 'pagamentos']);
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Erro ao finalizar venda', [
                'venda_id' => $venda->id,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }

    /**
     * Cancela uma venda
     * 
     * @param Venda $venda
     * @param string $motivo Motivo do cancelamento
     * @return Venda
     */
    public function cancelar(Venda $venda, string $motivo): Venda
    {
        if ($venda->isCancelada()) {
            throw new \Exception('Esta venda já está cancelada.');
        }

        if ($venda->isFinalizada()) {
            // Se já foi finalizada, precisa estornar o estoque
            DB::beginTransaction();
            
            try {
                foreach ($venda->itens as $item) {
                    $produto = $item->produto;
                    
                    if ($produto && $produto->controla_estoque) {
                        // Estornar estoque (entrada)
                        $this->estoqueService->registrarMovimentacao([
                            'produto_id' => $produto->id,
                            'tipo' => \App\Models\EstoqueMovimentacao::TIPO_ENTRADA,
                            'quantidade' => $item->quantidade,
                            'valor_unitario' => $item->preco_unitario,
                            'origem' => 'venda_cancelada',
                            'origem_id' => $venda->id,
                            'observacoes' => "Estorno por cancelamento da venda #{$venda->id}",
                        ]);
                    }
                }

                $venda->update([
                    'status' => Venda::STATUS_CANCELADA,
                    'motivo_cancelamento' => $motivo,
                    'cancelado_por' => auth()->id(),
                    'cancelado_em' => now(),
                ]);

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } else {
            // Se ainda não foi finalizada, apenas marca como cancelada
            $venda->update([
                'status' => Venda::STATUS_CANCELADA,
                'motivo_cancelamento' => $motivo,
                'cancelado_por' => auth()->id(),
                'cancelado_em' => now(),
            ]);
        }

        Log::info('Venda cancelada', [
            'venda_id' => $venda->id,
            'motivo' => $motivo,
        ]);

        return $venda->fresh(['cliente', 'usuario', 'itens.produto', 'pagamentos']);
    }

    /**
     * Adiciona um pagamento à venda
     * 
     * @param Venda $venda
     * @param array $data Dados do pagamento
     * @return VendaPagamento
     */
    public function adicionarPagamento(Venda $venda, array $data): VendaPagamento
    {
        $valorRecebido = $data['valor_recebido'] ?? $data['valor'];
        $troco = 0;

        // Calcular troco se for dinheiro
        if ($data['forma_pagamento'] === VendaPagamento::FORMA_DINHEIRO && $valorRecebido > $data['valor']) {
            $troco = $valorRecebido - $data['valor'];
        }

        $pagamento = VendaPagamento::create([
            'tenant_id' => $venda->tenant_id,
            'venda_id' => $venda->id,
            'forma_pagamento' => $data['forma_pagamento'],
            'valor' => $data['valor'],
            'parcelas' => $data['parcelas'] ?? 1,
            'valor_recebido' => $valorRecebido,
            'troco' => $troco,
            'observacoes' => $data['observacoes'] ?? null,
        ]);

        return $pagamento;
    }

    /**
     * Valida itens e estoque antes de criar a venda
     * 
     * @param array $itens
     * @return void
     * @throws \Exception
     */
    protected function validarItensEEstoque(array $itens): void
    {
        foreach ($itens as $item) {
            $produto = Produto::forCurrentTenant()->find($item['produto_id']);
            
            if (!$produto) {
                throw new \Exception("Produto não encontrado.");
            }

            if (!$produto->ativo) {
                throw new \Exception("Produto '{$produto->nome}' está inativo.");
            }

            if ($produto->controla_estoque) {
                $quantidade = $item['quantidade'] ?? 1;
                
                if (!$produto->temEstoque($quantidade)) {
                    throw new \Exception("Produto '{$produto->nome}' não possui estoque suficiente. Disponível: {$produto->estoque_atual}");
                }
            }
        }
    }

    /**
     * Calcula o subtotal dos itens
     * 
     * @param array $itens
     * @return float
     */
    protected function calcularSubtotal(array $itens): float
    {
        $subtotal = 0;

        foreach ($itens as $item) {
            $produto = Produto::forCurrentTenant()->find($item['produto_id']);
            $precoUnitario = $item['preco_unitario'] ?? $produto->preco_atual;
            $quantidade = $item['quantidade'] ?? 1;
            $desconto = $item['desconto'] ?? 0;
            
            $subtotal += ($precoUnitario * $quantidade) - $desconto;
        }

        return $subtotal;
    }

    /**
     * Lista vendas do dia atual
     * 
     * @return LengthAwarePaginator
     */
    public function vendasDoDia(int $perPage = 50): LengthAwarePaginator
    {
        return Venda::forCurrentTenant()
            ->doDia()
            ->with(['cliente', 'usuario'])
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
}

