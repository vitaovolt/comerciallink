<?php

namespace App\Http\Controllers;

use App\Core\Services\FornecedorService;
use App\Http\Requests\StoreFornecedorRequest;
use App\Http\Requests\UpdateFornecedorRequest;
use App\Models\Fornecedor;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FornecedorController extends TenantController
{
    protected FornecedorService $fornecedorService;

    public function __construct(FornecedorService $fornecedorService)
    {
        $this->fornecedorService = $fornecedorService;
    }

    /**
     * Lista todos os fornecedores do tenant atual.
     */
    public function index(Request $request): Response
    {
        $filters = [
            'search' => $request->get('search'),
            'ativo' => $request->get('ativo'),
            'sort_field' => $request->get('sort_field', 'nome'),
            'sort_direction' => $request->get('sort_direction', 'asc'),
        ];

        $fornecedores = $this->fornecedorService->list($filters, 15);

        // Converter paginação para formato compatível
        $fornecedoresData = [
            'data' => $fornecedores->items(),
            'current_page' => $fornecedores->currentPage(),
            'last_page' => $fornecedores->lastPage(),
            'per_page' => $fornecedores->perPage(),
            'total' => $fornecedores->total(),
            'from' => $fornecedores->firstItem(),
            'to' => $fornecedores->lastItem(),
            'prev_page_url' => $fornecedores->previousPageUrl(),
            'next_page_url' => $fornecedores->nextPageUrl(),
        ];

        return Inertia::render('Fornecedores/Index', [
            'fornecedores' => $fornecedoresData,
            'filters' => $filters,
        ]);
    }

    /**
     * Exibe o formulário de criação de fornecedor.
     */
    public function create(): Response
    {
        return Inertia::render('Fornecedores/Create');
    }

    /**
     * Cria um novo fornecedor.
     */
    public function store(StoreFornecedorRequest $request)
    {
        $fornecedor = $this->fornecedorService->create($request->validated());

        return redirect()->route('fornecedores.show', $fornecedor)
            ->with('success', 'Fornecedor criado com sucesso!');
    }

    /**
     * Exibe um fornecedor específico.
     */
    public function show(Fornecedor $fornecedor): Response
    {
        // Valida se o fornecedor pertence ao tenant atual
        $this->ensureModelBelongsToTenant($fornecedor);

        return Inertia::render('Fornecedores/Show', [
            'fornecedor' => $fornecedor->load('tenant'),
        ]);
    }

    /**
     * Exibe o formulário de edição de fornecedor.
     */
    public function edit(Fornecedor $fornecedor): Response
    {
        // Valida se o fornecedor pertence ao tenant atual
        $this->ensureModelBelongsToTenant($fornecedor);

        return Inertia::render('Fornecedores/Edit', [
            'fornecedor' => $fornecedor,
        ]);
    }

    /**
     * Atualiza um fornecedor existente.
     */
    public function update(UpdateFornecedorRequest $request, Fornecedor $fornecedor)
    {
        // Valida se o fornecedor pertence ao tenant atual
        $this->ensureModelBelongsToTenant($fornecedor);

        $this->fornecedorService->update($fornecedor, $request->validated());

        return redirect()->route('fornecedores.show', $fornecedor)
            ->with('success', 'Fornecedor atualizado com sucesso!');
    }

    /**
     * Remove um fornecedor (soft delete).
     */
    public function destroy(Fornecedor $fornecedor)
    {
        // Valida se o fornecedor pertence ao tenant atual
        $this->ensureModelBelongsToTenant($fornecedor);

        $this->fornecedorService->delete($fornecedor);

        return redirect()->route('fornecedores.index')
            ->with('success', 'Fornecedor removido com sucesso!');
    }
}



