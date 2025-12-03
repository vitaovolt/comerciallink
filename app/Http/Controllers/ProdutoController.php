<?php

namespace App\Http\Controllers;

use App\Core\Services\ProdutoService;
use App\Http\Requests\StoreProdutoRequest;
use App\Http\Requests\UpdateProdutoRequest;
use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProdutoController extends TenantController
{
    protected ProdutoService $produtoService;

    public function __construct(ProdutoService $produtoService)
    {
        $this->produtoService = $produtoService;
    }

    /**
     * Lista todos os produtos do tenant atual.
     */
    public function index(Request $request): Response
    {
        $filters = [
            'search' => $request->get('search'),
            'ativo' => $request->get('ativo'),
            'categoria_id' => $request->get('categoria_id'),
            'estoque_baixo' => $request->get('estoque_baixo'),
            'sort_field' => $request->get('sort_field', 'nome'),
            'sort_direction' => $request->get('sort_direction', 'asc'),
        ];

        $produtos = $this->produtoService->list($filters, 15);

        // Buscar categorias para o filtro
        $categorias = Categoria::forCurrentTenant()
            ->ativo()
            ->orderBy('ordem')
            ->orderBy('nome')
            ->get(['id', 'nome', 'parent_id']);

        // Converter paginação para formato compatível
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

        return Inertia::render('Produtos/Index', [
            'produtos' => $produtosData,
            'categorias' => $categorias,
            'filters' => $filters,
        ]);
    }

    /**
     * Exibe o formulário de criação de produto.
     */
    public function create(): Response
    {
        // Buscar categorias com hierarquia para o select
        $categorias = $this->getCategoriasHierarquicas();

        return Inertia::render('Produtos/Create', [
            'categorias' => $categorias,
        ]);
    }

    /**
     * Cria um novo produto.
     */
    public function store(StoreProdutoRequest $request)
    {
        $produto = $this->produtoService->create($request->validated());

        return redirect()->route('produtos.show', $produto)
            ->with('success', 'Produto criado com sucesso!');
    }

    /**
     * Exibe um produto específico.
     */
    public function show(Produto $produto): Response
    {
        // Valida se o produto pertence ao tenant atual
        $this->ensureModelBelongsToTenant($produto);

        return Inertia::render('Produtos/Show', [
            'produto' => $produto->load(['categoria', 'variacoes', 'imagens']),
        ]);
    }

    /**
     * Exibe o formulário de edição de produto.
     */
    public function edit(Produto $produto): Response
    {
        // Valida se o produto pertence ao tenant atual
        $this->ensureModelBelongsToTenant($produto);

        // Buscar categorias com hierarquia para o select
        $categorias = $this->getCategoriasHierarquicas();

        return Inertia::render('Produtos/Edit', [
            'produto' => $produto->load(['categoria', 'variacoes', 'imagens']),
            'categorias' => $categorias,
        ]);
    }

    /**
     * Atualiza um produto existente.
     */
    public function update(UpdateProdutoRequest $request, Produto $produto)
    {
        // Valida se o produto pertence ao tenant atual
        $this->ensureModelBelongsToTenant($produto);

        $this->produtoService->update($produto, $request->validated());

        return redirect()->route('produtos.show', $produto)
            ->with('success', 'Produto atualizado com sucesso!');
    }

    /**
     * Remove um produto (soft delete).
     */
    public function destroy(Produto $produto)
    {
        // Valida se o produto pertence ao tenant atual
        $this->ensureModelBelongsToTenant($produto);

        $this->produtoService->delete($produto);

        return redirect()->route('produtos.index')
            ->with('success', 'Produto removido com sucesso!');
    }

    /**
     * Busca categorias com hierarquia formatada para selects
     * 
     * @return array
     */
    private function getCategoriasHierarquicas(): array
    {
        // Buscar todas as categorias ativas
        $todasCategorias = Categoria::forCurrentTenant()
            ->ativo()
            ->with('parent')
            ->orderBy('ordem')
            ->orderBy('nome')
            ->get(['id', 'nome', 'parent_id']);

        // Organizar em hierarquia
        $categoriasFormatadas = [];
        
        foreach ($todasCategorias as $categoria) {
            $nomeFormatado = $categoria->nome;
            
            // Se tiver pai, adicionar indentação visual
            if ($categoria->parent_id) {
                $nomeFormatado = '  └─ ' . $nomeFormatado;
            }
            
            $categoriasFormatadas[] = [
                'id' => $categoria->id,
                'nome' => $nomeFormatado,
                'parent_id' => $categoria->parent_id,
            ];
        }
        
        return $categoriasFormatadas;
    }
}

