<?php

namespace App\Core\Services;

use App\Models\Cliente;
use App\Models\Produto;
use Illuminate\Support\Collection;

class PDVService
{
    /**
     * Busca produto por código de barras, código ou nome
     * 
     * @param string $termo Termo de busca
     * @return Collection
     */
    public function buscarProduto(string $termo): Collection
    {
        $termo = trim($termo);
        
        if (empty($termo)) {
            return collect();
        }

        $query = Produto::forCurrentTenant()
            ->ativo()
            ->where(function ($q) use ($termo) {
                $q->where('codigo_barras', $termo)
                  ->orWhere('codigo', $termo)
                  ->orWhere('nome', 'like', "%{$termo}%");
            });

        return $query->limit(10)->get();
    }

    /**
     * Busca produto exato por código de barras (para scanner)
     * 
     * @param string $codigoBarras
     * @return Produto|null
     */
    public function buscarPorCodigoBarras(string $codigoBarras): ?Produto
    {
        return Produto::forCurrentTenant()
            ->ativo()
            ->where('codigo_barras', $codigoBarras)
            ->first();
    }

    /**
     * Busca cliente por nome, CPF, email ou telefone
     * 
     * @param string $termo Termo de busca
     * @return Collection
     */
    public function buscarCliente(string $termo): Collection
    {
        $termo = trim($termo);
        
        if (empty($termo)) {
            return collect();
        }

        $query = Cliente::forCurrentTenant()
            ->ativo()
            ->where(function ($q) use ($termo) {
                $q->where('nome', 'like', "%{$termo}%")
                  ->orWhere('cpf', 'like', "%{$termo}%")
                  ->orWhere('email', 'like', "%{$termo}%")
                  ->orWhere('telefone', 'like', "%{$termo}%");
            });

        return $query->limit(10)->get();
    }

    /**
     * Verifica se o produto tem estoque disponível
     * 
     * @param Produto $produto
     * @param float $quantidade
     * @return array ['disponivel' => bool, 'quantidade_disponivel' => float, 'mensagem' => string]
     */
    public function verificarEstoque(Produto $produto, float $quantidade = 1): array
    {
        if (!$produto->controla_estoque) {
            return [
                'disponivel' => true,
                'quantidade_disponivel' => null,
                'mensagem' => 'Produto sem controle de estoque',
            ];
        }

        $disponivel = $produto->temEstoque($quantidade);
        $quantidadeDisponivel = $produto->estoque_atual;

        $mensagem = $disponivel 
            ? "Estoque disponível: {$quantidadeDisponivel}"
            : "Estoque insuficiente. Disponível: {$quantidadeDisponivel}";

        return [
            'disponivel' => $disponivel,
            'quantidade_disponivel' => $quantidadeDisponivel,
            'mensagem' => $mensagem,
        ];
    }

    /**
     * Calcula o troco
     * 
     * @param float $total Total da venda
     * @param float $valorRecebido Valor recebido do cliente
     * @return array ['troco' => float, 'suficiente' => bool]
     */
    public function calcularTroco(float $total, float $valorRecebido): array
    {
        $troco = $valorRecebido - $total;
        $suficiente = $valorRecebido >= $total;

        return [
            'troco' => max(0, $troco),
            'suficiente' => $suficiente,
            'faltante' => $suficiente ? 0 : abs($troco),
        ];
    }

    /**
     * Lista produtos para exibição no PDV (ativos, com estoque)
     * 
     * @param int $limit Limite de resultados
     * @return Collection
     */
    public function listarProdutosParaPDV(int $limit = 100): Collection
    {
        return Produto::forCurrentTenant()
            ->ativo()
            ->with('categoria')
            ->orderBy('nome')
            ->limit($limit)
            ->get()
            ->map(function ($produto) {
                return [
                    'id' => $produto->id,
                    'nome' => $produto->nome,
                    'codigo' => $produto->codigo,
                    'codigo_barras' => $produto->codigo_barras,
                    'preco_venda' => $produto->preco_venda,
                    'preco_promocional' => $produto->preco_promocional,
                    'preco_atual' => $produto->preco_atual,
                    'em_promocao' => $produto->estaEmPromocao(),
                    'estoque_atual' => $produto->estoque_atual,
                    'controla_estoque' => $produto->controla_estoque,
                    'tem_estoque' => $produto->controla_estoque ? $produto->temEstoque() : true,
                    'categoria' => $produto->categoria ? $produto->categoria->nome : null,
                ];
            });
    }

    /**
     * Lista categorias com produtos para PDV
     * 
     * @return Collection
     */
    public function listarCategoriasComProdutos(): Collection
    {
        return \App\Models\Categoria::forCurrentTenant()
            ->ativo()
            ->whereNull('parent_id') // Apenas categorias principais
            ->with(['produtos' => function ($query) {
                $query->ativo()
                      ->orderBy('nome');
            }])
            ->orderBy('ordem')
            ->get();
    }
}


