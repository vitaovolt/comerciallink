<?php

namespace App\Core\Middleware;

use App\Core\Services\TenantService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetTenantMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Define o tenant atual baseado no usuário autenticado.
     * Isso permite que o isolamento funcione automaticamente em todas as queries.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Desabilitar Global Scope antes de buscar usuário para evitar loop infinito
        \App\Models\User::disableTenantScope();
        
        try {
            // Se o usuário estiver autenticado, definir o tenant atual
            // IMPORTANTE: Buscar tenant diretamente pelo ID para evitar loop infinito
            // Não usar auth()->user()->tenant pois isso dispara o Global Scope
            if (auth()->check()) {
                $user = auth()->user();
                if ($user && $user->tenant_id) {
                    // Buscar tenant diretamente sem passar pelo relacionamento do User
                    $tenant = \App\Core\Models\Tenant::find($user->tenant_id);
                    
                    if ($tenant) {
                        TenantService::setCurrentTenant($tenant);
                    }
                }
            }
        } finally {
            // Reabilitar Global Scope após definir o tenant
            \App\Models\User::enableTenantScope();
        }

        return $next($request);
    }
}

