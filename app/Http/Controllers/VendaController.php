<?php

namespace App\Http\Controllers;

use App\Core\Services\VendaService;
use App\Models\Venda;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VendaController extends TenantController
{
    protected VendaService $vendaService;

    public function __construct(VendaService $vendaService)
    {
        $this->vendaService = $vendaService;
    }

    /**
     * Lista todas as vendas
     */
    public function index(Request $request): Response
    {
        $filters = [
            'status' => $request->get('status'),
            'tipo' => $request->get('tipo'),
            'cliente_id' => $request->get('cliente_id'),
            'data_inicio' => $request->get('data_inicio'),
            'data_fim' => $request->get('data_fim'),
            'search' => $request->get('search'),
            'sort_field' => $request->get('sort_field', 'created_at'),
            'sort_direction' => $request->get('sort_direction', 'desc'),
        ];

        $vendas = $this->vendaService->list($filters, 15);

        // Converter paginação
        $vendasData = [
            'data' => $vendas->items(),
            'current_page' => $vendas->currentPage(),
            'last_page' => $vendas->lastPage(),
            'per_page' => $vendas->perPage(),
            'total' => $vendas->total(),
            'from' => $vendas->firstItem(),
            'to' => $vendas->lastItem(),
            'prev_page_url' => $vendas->previousPageUrl(),
            'next_page_url' => $vendas->nextPageUrl(),
        ];

        return Inertia::render('Vendas/Index', [
            'vendas' => $vendasData,
            'filters' => $filters,
        ]);
    }

    /**
     * Exibe detalhes de uma venda específica
     */
    public function show(Venda $venda): Response
    {
        $this->ensureModelBelongsToTenant($venda);

        $venda->load(['cliente', 'usuario', 'itens.produto', 'pagamentos', 'canceladoPor']);

        return Inertia::render('Vendas/Show', [
            'venda' => $venda,
        ]);
    }

    /**
     * Cancela uma venda
     */
    public function cancelar(Request $request, Venda $venda)
    {
        $this->ensureModelBelongsToTenant($venda);

        $request->validate([
            'motivo' => 'required|string|min:10|max:500',
        ]);

        try {
            $venda = $this->vendaService->cancelar($venda, $request->input('motivo'));

            return redirect()->route('vendas.show', $venda)
                ->with('success', 'Venda cancelada com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Retorna vendas do dia (para o PDV)
     */
    public function vendasDoDia(Request $request)
    {
        $vendas = $this->vendaService->vendasDoDia(50);

        if ($request->expectsJson()) {
            return response()->json([
                'vendas' => $vendas->items(),
            ]);
        }

        return Inertia::render('PDV/VendasDoDia', [
            'vendas' => $vendas->items(),
        ]);
    }
}


