<?php

namespace App\Http\Controllers;

use App\Core\Services\ClienteService;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ClienteController extends TenantController
{
    protected ClienteService $clienteService;

    public function __construct(ClienteService $clienteService)
    {
        $this->clienteService = $clienteService;
    }

    /**
     * Lista todos os clientes do tenant atual.
     */
    public function index(Request $request): Response
    {
        $filters = [
            'search' => $request->get('search'),
            'ativo' => $request->get('ativo'),
            'sort_field' => $request->get('sort_field', 'nome'),
            'sort_direction' => $request->get('sort_direction', 'asc'),
        ];

        $clientes = $this->clienteService->list($filters, 15);

        // Converter paginação para formato compatível
        $clientesData = [
            'data' => $clientes->items(),
            'current_page' => $clientes->currentPage(),
            'last_page' => $clientes->lastPage(),
            'per_page' => $clientes->perPage(),
            'total' => $clientes->total(),
            'from' => $clientes->firstItem(),
            'to' => $clientes->lastItem(),
            'prev_page_url' => $clientes->previousPageUrl(),
            'next_page_url' => $clientes->nextPageUrl(),
        ];

        return Inertia::render('Clientes/Index', [
            'clientes' => $clientesData,
            'filters' => $filters,
        ]);
    }

    /**
     * Exibe o formulário de criação de cliente.
     */
    public function create(): Response
    {
        return Inertia::render('Clientes/Create');
    }

    /**
     * Cria um novo cliente.
     */
    public function store(StoreClienteRequest $request)
    {
        $cliente = $this->clienteService->create($request->validated());

        return redirect()->route('clientes.show', $cliente)
            ->with('success', 'Cliente criado com sucesso!');
    }

    /**
     * Exibe um cliente específico.
     */
    public function show(Cliente $cliente): Response
    {
        // Valida se o cliente pertence ao tenant atual
        $this->ensureModelBelongsToTenant($cliente);

        return Inertia::render('Clientes/Show', [
            'cliente' => $cliente->load('tenant'),
        ]);
    }

    /**
     * Exibe o formulário de edição de cliente.
     */
    public function edit(Cliente $cliente): Response
    {
        // Valida se o cliente pertence ao tenant atual
        $this->ensureModelBelongsToTenant($cliente);

        return Inertia::render('Clientes/Edit', [
            'cliente' => $cliente,
        ]);
    }

    /**
     * Atualiza um cliente existente.
     */
    public function update(UpdateClienteRequest $request, Cliente $cliente)
    {
        // Valida se o cliente pertence ao tenant atual
        $this->ensureModelBelongsToTenant($cliente);

        $this->clienteService->update($cliente, $request->validated());

        return redirect()->route('clientes.show', $cliente)
            ->with('success', 'Cliente atualizado com sucesso!');
    }

    /**
     * Remove um cliente (soft delete).
     */
    public function destroy(Cliente $cliente)
    {
        // Valida se o cliente pertence ao tenant atual
        $this->ensureModelBelongsToTenant($cliente);

        $this->clienteService->delete($cliente);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente removido com sucesso!');
    }
}
