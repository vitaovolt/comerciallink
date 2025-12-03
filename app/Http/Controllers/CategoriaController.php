<?php

namespace App\Http\Controllers;

use App\Core\Services\CategoriaService;
use App\Http\Requests\StoreCategoriaRequest;
use App\Http\Requests\UpdateCategoriaRequest;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CategoriaController extends TenantController
{
    protected CategoriaService $categoriaService;

    public function __construct(CategoriaService $categoriaService)
    {
        $this->categoriaService = $categoriaService;
    }

    /**
     * Lista todas as categorias do tenant atual.
     */
    public function index(Request $request): Response
    {
        $filters = [
            'search' => $request->get('search'),
            'ativo' => $request->get('ativo'),
            'parent_id' => $request->get('parent_id'),
            'sort_field' => $request->get('sort_field', 'ordem'),
            'sort_direction' => $request->get('sort_direction', 'asc'),
        ];

        $categorias = $this->categoriaService->list($filters, 15);

        // Buscar categorias principais para o filtro
        $categoriasPrincipais = $this->categoriaService->all(true, true);

        // Converter paginação para formato compatível
        $categoriasData = [
            'data' => $categorias->items(),
            'current_page' => $categorias->currentPage(),
            'last_page' => $categorias->lastPage(),
            'per_page' => $categorias->perPage(),
            'total' => $categorias->total(),
            'from' => $categorias->firstItem(),
            'to' => $categorias->lastItem(),
            'prev_page_url' => $categorias->previousPageUrl(),
            'next_page_url' => $categorias->nextPageUrl(),
        ];

        return Inertia::render('Categorias/Index', [
            'categorias' => $categoriasData,
            'categoriasPrincipais' => $categoriasPrincipais,
            'filters' => $filters,
        ]);
    }

    /**
     * Exibe o formulário de criação de categoria.
     */
    public function create(): Response
    {
        // Buscar categorias principais para o select de categoria pai
        $categoriasPrincipais = $this->categoriaService->all(true, true);

        return Inertia::render('Categorias/Create', [
            'categoriasPrincipais' => $categoriasPrincipais,
        ]);
    }

    /**
     * Cria um novo categoria.
     */
    public function store(StoreCategoriaRequest $request)
    {
        $categoria = $this->categoriaService->create($request->validated());

        return redirect()->route('categorias.show', $categoria)
            ->with('success', 'Categoria criada com sucesso!');
    }

    /**
     * Exibe um categoria específico.
     */
    public function show(Categoria $categoria): Response
    {
        // Valida se a categoria pertence ao tenant atual
        $this->ensureModelBelongsToTenant($categoria);

        return Inertia::render('Categorias/Show', [
            'categoria' => $categoria->load(['parent', 'children', 'produtos']),
        ]);
    }

    /**
     * Exibe o formulário de edição de categoria.
     */
    public function edit(Categoria $categoria): Response
    {
        // Valida se a categoria pertence ao tenant atual
        $this->ensureModelBelongsToTenant($categoria);

        // Buscar categorias principais para o select (excluindo a própria categoria)
        $categoriasPrincipais = Categoria::forCurrentTenant()
            ->ativo()
            ->principais()
            ->where('id', '!=', $categoria->id)
            ->orderBy('nome')
            ->get(['id', 'nome']);

        return Inertia::render('Categorias/Edit', [
            'categoria' => $categoria->load(['parent', 'children']),
            'categoriasPrincipais' => $categoriasPrincipais,
        ]);
    }

    /**
     * Atualiza um categoria existente.
     */
    public function update(UpdateCategoriaRequest $request, Categoria $categoria)
    {
        // Valida se a categoria pertence ao tenant atual
        $this->ensureModelBelongsToTenant($categoria);

        $this->categoriaService->update($categoria, $request->validated());

        return redirect()->route('categorias.show', $categoria)
            ->with('success', 'Categoria atualizada com sucesso!');
    }

    /**
     * Remove um categoria (soft delete).
     */
    public function destroy(Categoria $categoria)
    {
        // Valida se a categoria pertence ao tenant atual
        $this->ensureModelBelongsToTenant($categoria);

        try {
            $this->categoriaService->delete($categoria);

            return redirect()->route('categorias.index')
                ->with('success', 'Categoria removida com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }
}



