<?php

namespace App\Http\Controllers;

use App\Core\Services\EstoqueService;
use App\Http\Requests\StoreEstoqueMovimentacaoRequest;
use App\Models\EstoqueMovimentacao;
use App\Models\EstoqueReserva;
use App\Models\Produto;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EstoqueController extends TenantController
{
    protected EstoqueService $estoqueService;

    public function __construct(EstoqueService $estoqueService)
    {
        $this->estoqueService = $estoqueService;
    }

    /**
     * Lista produtos com informações de estoque
     */
    public function index(Request $request): Response
    {
        $filters = [
            'search' => $request->get('search'),
            'estoque_baixo' => $request->get('estoque_baixo'),
            'sort_field' => $request->get('sort_field', 'nome'),
            'sort_direction' => $request->get('sort_direction', 'asc'),
        ];

        $produtos = $this->estoqueService->listarProdutos($filters, 15);

        // Converter paginação
        $produtosData = [
            'data' => $produtos->items(),
            'current_page' => $produtos->currentPage(),
            'last_page' => $produtos->lastPage(),
            'per_page' => $produtos->perPage(),
            'total' => $produtos->total(),
            'from' => $produtos->firstItem(),
            'to' => $produtos->lastItem(),
            'prev_page_url' => $produtos->previousPageUrl(),
            'next_page_url' => $produtos->nextPageUrl(),
        ];

        // Produtos com estoque baixo
        $produtosEstoqueBaixo = $this->estoqueService->produtosComEstoqueBaixo();

        return Inertia::render('Estoque/Index', [
            'produtos' => $produtosData,
            'filters' => $filters,
            'produtosEstoqueBaixo' => $produtosEstoqueBaixo,
        ]);
    }

    /**
     * Exibe o formulário de movimentação de estoque
     */
    public function create(Request $request): Response
    {
        $produtoId = $request->get('produto_id');
        $produto = null;

        if ($produtoId) {
            $produto = Produto::forCurrentTenant()->find($produtoId);
        }

        // Buscar produtos que controlam estoque para o select
        $produtos = Produto::forCurrentTenant()
            ->where('controla_estoque', true)
            ->where('ativo', true)
            ->orderBy('nome')
            ->get(['id', 'nome', 'codigo', 'estoque_atual', 'unidade_medida']);

        return Inertia::render('Estoque/Create', [
            'produto' => $produto,
            'produtos' => $produtos,
            'tiposMovimentacao' => [
                EstoqueMovimentacao::TIPO_ENTRADA => 'Entrada',
                EstoqueMovimentacao::TIPO_SAIDA => 'Saída',
                EstoqueMovimentacao::TIPO_AJUSTE => 'Ajuste',
                EstoqueMovimentacao::TIPO_TRANSFERENCIA_ENTRADA => 'Transferência (Entrada)',
                EstoqueMovimentacao::TIPO_TRANSFERENCIA_SAIDA => 'Transferência (Saída)',
                EstoqueMovimentacao::TIPO_PERDA => 'Perda',
                EstoqueMovimentacao::TIPO_QUEBRA => 'Quebra',
            ],
        ]);
    }

    /**
     * Registra uma movimentação de estoque
     */
    public function store(StoreEstoqueMovimentacaoRequest $request)
    {
        $validated = $request->validated();

        // Validar se produto pertence ao tenant
        $produto = Produto::forCurrentTenant()->findOrFail($validated['produto_id']);
        $this->ensureModelBelongsToTenant($produto);

        $movimentacao = $this->estoqueService->registrarMovimentacao($validated);

        return redirect()->route('estoque.movimentacoes.show', $movimentacao)
            ->with('success', 'Movimentação registrada com sucesso!');
    }

    /**
     * Lista movimentações de estoque
     */
    public function movimentacoes(Request $request): Response
    {
        $filters = [
            'produto_id' => $request->get('produto_id'),
            'tipo' => $request->get('tipo'),
            'data_inicio' => $request->get('data_inicio'),
            'data_fim' => $request->get('data_fim'),
        ];

        $movimentacoes = $this->estoqueService->listarMovimentacoes($filters, 15);

        $movimentacoesData = [
            'data' => $movimentacoes->items(),
            'current_page' => $movimentacoes->currentPage(),
            'last_page' => $movimentacoes->lastPage(),
            'per_page' => $movimentacoes->perPage(),
            'total' => $movimentacoes->total(),
            'from' => $movimentacoes->firstItem(),
            'to' => $movimentacoes->lastItem(),
            'prev_page_url' => $movimentacoes->previousPageUrl(),
            'next_page_url' => $movimentacoes->nextPageUrl(),
        ];

        return Inertia::render('Estoque/Movimentacoes', [
            'movimentacoes' => $movimentacoesData,
            'filters' => $filters,
            'tiposMovimentacao' => [
                EstoqueMovimentacao::TIPO_ENTRADA => 'Entrada',
                EstoqueMovimentacao::TIPO_SAIDA => 'Saída',
                EstoqueMovimentacao::TIPO_AJUSTE => 'Ajuste',
                EstoqueMovimentacao::TIPO_TRANSFERENCIA_ENTRADA => 'Transferência (Entrada)',
                EstoqueMovimentacao::TIPO_TRANSFERENCIA_SAIDA => 'Transferência (Saída)',
                EstoqueMovimentacao::TIPO_PERDA => 'Perda',
                EstoqueMovimentacao::TIPO_QUEBRA => 'Quebra',
            ],
        ]);
    }

    /**
     * Exibe detalhes de uma movimentação
     */
    public function showMovimentacao(EstoqueMovimentacao $movimentacao): Response
    {
        $this->ensureModelBelongsToTenant($movimentacao);

        return Inertia::render('Estoque/ShowMovimentacao', [
            'movimentacao' => $movimentacao->load(['produto', 'usuario']),
            'tiposMovimentacao' => [
                EstoqueMovimentacao::TIPO_ENTRADA => 'Entrada',
                EstoqueMovimentacao::TIPO_SAIDA => 'Saída',
                EstoqueMovimentacao::TIPO_AJUSTE => 'Ajuste',
                EstoqueMovimentacao::TIPO_TRANSFERENCIA_ENTRADA => 'Transferência (Entrada)',
                EstoqueMovimentacao::TIPO_TRANSFERENCIA_SAIDA => 'Transferência (Saída)',
                EstoqueMovimentacao::TIPO_PERDA => 'Perda',
                EstoqueMovimentacao::TIPO_QUEBRA => 'Quebra',
            ],
        ]);
    }

    /**
     * Exibe detalhes de um produto (com histórico de movimentações)
     */
    public function show(Produto $produto): Response
    {
        $this->ensureModelBelongsToTenant($produto);

        $movimentacoes = EstoqueMovimentacao::forCurrentTenant()
            ->porProduto($produto->id)
            ->with('usuario')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        $reservasAtivas = EstoqueReserva::forCurrentTenant()
            ->porProduto($produto->id)
            ->ativas()
            ->get();

        $estoqueDisponivel = $this->estoqueService->calcularEstoqueDisponivel($produto);

        return Inertia::render('Estoque/Show', [
            'produto' => $produto->load('categoria'),
            'movimentacoes' => $movimentacoes,
            'reservasAtivas' => $reservasAtivas,
            'estoqueDisponivel' => $estoqueDisponivel,
        ]);
    }
}
