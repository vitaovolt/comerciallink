<?php

namespace App\Core\Middleware;

use App\Core\Services\TenantService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware que garante que o usuário só acesse recursos do seu próprio tenant.
 * 
 * Este middleware valida que:
 * 1. O usuário está autenticado
 * 2. O usuário tem um tenant associado
 * 3. Qualquer parâmetro de rota que seja um tenant_id pertence ao tenant do usuário
 */
class EnsureTenantIsolation
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Se não estiver autenticado, deixa passar (outros middlewares tratarão)
        if (!auth()->check()) {
            return $next($request);
        }

        // Verifica se o usuário tem um tenant
        $currentTenantId = TenantService::getCurrentTenantId();
        
        if ($currentTenantId === null) {
            abort(403, 'Usuário não possui tenant associado.');
        }

        // Valida se há parâmetros de rota que são tenant_id
        // Por exemplo: /tenants/{tenant}/users - garante que {tenant} seja o tenant do usuário
        if ($request->route('tenant') || $request->route('tenantId')) {
            $routeTenantId = (int) ($request->route('tenant') ?? $request->route('tenantId'));
            
            if ($routeTenantId !== $currentTenantId) {
                abort(403, 'Acesso negado: você não tem permissão para acessar este tenant.');
            }
        }

        // Valida se há parâmetros de query que são tenant_id (proteção adicional)
        if ($request->has('tenant_id')) {
            $queryTenantId = (int) $request->query('tenant_id');
            
            if ($queryTenantId !== $currentTenantId) {
                abort(403, 'Acesso negado: tentativa de acessar dados de outro tenant.');
            }
        }

        return $next($request);
    }
}

