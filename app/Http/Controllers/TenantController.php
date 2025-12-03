<?php

namespace App\Http\Controllers;

use App\Core\Services\TenantService;
use Illuminate\Http\Request;

/**
 * Controller base para operações que requerem isolamento de tenant.
 * 
 * Este controller fornece métodos auxiliares para validar e trabalhar
 * com dados do tenant atual automaticamente.
 */
abstract class TenantController extends Controller
{
    /**
     * Obtém o tenant atual
     */
    protected function getCurrentTenant()
    {
        return TenantService::getCurrentTenant();
    }

    /**
     * Obtém o ID do tenant atual
     */
    protected function getCurrentTenantId(): ?int
    {
        return TenantService::getCurrentTenantId();
    }

    /**
     * Verifica se o tenant fornecido pertence ao tenant atual
     * 
     * @throws \Illuminate\Http\Exceptions\HttpResponseException
     */
    protected function ensureTenantAccess(int|string $tenantId): void
    {
        $currentTenantId = $this->getCurrentTenantId();

        if ($currentTenantId === null) {
            abort(403, 'Nenhum tenant definido para esta requisição.');
        }

        if ((int) $tenantId !== $currentTenantId) {
            abort(403, 'Acesso negado: este recurso pertence a outro tenant.');
        }
    }

    /**
     * Verifica se o modelo pertence ao tenant atual
     * 
     * @param mixed $model Modelo que deve ter tenant_id
     * @throws \Illuminate\Http\Exceptions\HttpResponseException
     */
    protected function ensureModelBelongsToTenant($model): void
    {
        if (!isset($model->tenant_id)) {
            abort(500, 'Modelo não possui tenant_id.');
        }

        $this->ensureTenantAccess($model->tenant_id);
    }

    /**
     * Aplica filtro de tenant em uma query builder
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function applyTenantScope($query)
    {
        $tenantId = $this->getCurrentTenantId();
        
        if ($tenantId !== null) {
            return $query->where('tenant_id', $tenantId);
        }
        
        // Se não houver tenant, retorna query vazia
        return $query->whereRaw('1 = 0');
    }
}

