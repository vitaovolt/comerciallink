<?php

namespace App\Http\Controllers;

use App\Core\Services\PDVService;
use App\Core\Services\VendaService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PDVController extends TenantController
{
    protected PDVService $pdvService;
    protected VendaService $vendaService;

    public function __construct(PDVService $pdvService, VendaService $vendaService)
    {
        $this->pdvService = $pdvService;
        $this->vendaService = $vendaService;
    }

    /**
     * Tela principal do PDV
     */
    public function index(): Response
    {
        $produtos = $this->pdvService->listarProdutosParaPDV(100);
        $categorias = $this->pdvService->listarCategoriasComProdutos();

        return Inertia::render('PDV/Index', [
            'produtos' => $produtos,
            'categorias' => $categorias,
        ]);
    }

    /**
     * Busca produto por termo (código, código de barras, nome)
     */
    public function buscarProduto(Request $request)
    {
        $request->validate([
            'termo' => 'required|string|min:1',
        ]);

        $termo = $request->input('termo');
        $produtos = $this->pdvService->buscarProduto($termo);

        return response()->json([
            'produtos' => $produtos,
        ]);
    }

    /**
     * Busca produto por código de barras (para scanner)
     */
    public function buscarPorCodigoBarras(Request $request)
    {
        $request->validate([
            'codigo_barras' => 'required|string',
        ]);

        $codigoBarras = $request->input('codigo_barras');
        $produto = $this->pdvService->buscarPorCodigoBarras($codigoBarras);

        if (!$produto) {
            return response()->json([
                'produto' => null,
                'mensagem' => 'Produto não encontrado',
            ], 404);
        }

        // Verificar estoque
        $estoque = $this->pdvService->verificarEstoque($produto, 1);

        return response()->json([
            'produto' => [
                'id' => $produto->id,
                'nome' => $produto->nome,
                'codigo' => $produto->codigo,
                'codigo_barras' => $produto->codigo_barras,
                'preco_atual' => $produto->preco_atual,
                'em_promocao' => $produto->estaEmPromocao(),
                'estoque' => $estoque,
            ],
        ]);
    }

    /**
     * Busca cliente para a venda
     */
    public function buscarCliente(Request $request)
    {
        $request->validate([
            'termo' => 'required|string|min:1',
        ]);

        $termo = $request->input('termo');
        $clientes = $this->pdvService->buscarCliente($termo);

        return response()->json([
            'clientes' => $clientes,
        ]);
    }

    /**
     * Verifica estoque de um produto
     */
    public function verificarEstoque(Request $request)
    {
        $request->validate([
            'produto_id' => 'required|exists:produtos,id',
            'quantidade' => 'nullable|numeric|min:0.001',
        ]);

        $produto = \App\Models\Produto::forCurrentTenant()->findOrFail($request->input('produto_id'));
        $quantidade = $request->input('quantidade', 1);

        $estoque = $this->pdvService->verificarEstoque($produto, $quantidade);

        return response()->json($estoque);
    }

    /**
     * Calcula o troco
     */
    public function calcularTroco(Request $request)
    {
        $request->validate([
            'total' => 'required|numeric|min:0',
            'valor_recebido' => 'required|numeric|min:0',
        ]);

        $total = $request->input('total');
        $valorRecebido = $request->input('valor_recebido');

        $resultado = $this->pdvService->calcularTroco($total, $valorRecebido);

        return response()->json($resultado);
    }

    /**
     * Cria uma nova venda (processa o carrinho do PDV)
     */
    public function criarVenda(Request $request)
    {
        $tipo = $request->input('tipo', 'balcao');
        
        $validated = $request->validate([
            'cliente_id' => $tipo === 'delivery' ? 'required|exists:clientes,id' : 'nullable|exists:clientes,id',
            'tipo' => 'nullable|in:balcao,delivery',
            'itens' => 'required|array|min:1',
            'itens.*.produto_id' => 'required|exists:produtos,id',
            'itens.*.quantidade' => 'required|numeric|min:0.001',
            'itens.*.preco_unitario' => 'required|numeric|min:0',
            'itens.*.desconto' => 'nullable|numeric|min:0',
            'desconto' => 'nullable|numeric|min:0',
            'taxa_entrega' => 'nullable|numeric|min:0',
            'pagamentos' => 'required|array|min:1',
            'pagamentos.*.forma_pagamento' => 'required|in:dinheiro,cartao_debito,cartao_credito,pix,debito_conta',
            'pagamentos.*.valor' => 'required|numeric|min:0.01',
            'pagamentos.*.valor_recebido' => 'nullable|numeric|min:0',
            'pagamentos.*.parcelas' => 'nullable|integer|min:1',
            'observacoes' => 'nullable|string|max:1000',
        ]);

        try {
            // Criar venda
            $venda = $this->vendaService->create($validated);

            // Finalizar venda (atualiza estoque)
            $venda = $this->vendaService->finalizar($venda);

            return response()->json([
                'success' => true,
                'venda' => $venda->load(['cliente', 'usuario', 'itens.produto', 'pagamentos']),
                'mensagem' => 'Venda realizada com sucesso!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'mensagem' => $e->getMessage(),
            ], 422);
        }
    }
}

