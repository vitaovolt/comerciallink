<?php

namespace App\Core\Middleware;

use App\Core\Models\Module;
use App\Core\Services\TenantService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModuleAccess
{
    /**
     * Handle an incoming request.
     *
     * Verifica se o tenant atual tem acesso ao módulo especificado.
     * O nome do módulo deve ser passado como parâmetro na rota ou via request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $moduleSlug): Response
    {
        $tenant = TenantService::getCurrentTenant();

        if (!$tenant) {
            abort(403, 'Tenant não identificado.');
        }

        if (!$tenant->hasModule($moduleSlug)) {
            // Buscar informações do módulo para mensagem mais amigável
            $module = Module::where('slug', $moduleSlug)->first();
            $moduleName = $module ? $module->name : $moduleSlug;

            // Se for uma requisição Inertia, redirecionar para configurações com mensagem
            if ($request->header('X-Inertia')) {
                return redirect()
                    ->route('configuracoes.index')
                    ->with('error', "O módulo '{$moduleName}' não está ativo. Ative-o nas configurações para acessar esta funcionalidade.");
            }

            // Para requisições não-Inertia (API, etc), retornar 403
            abort(403, "Você não tem acesso ao módulo '{$moduleName}'. Ative-o nas configurações para acessar esta funcionalidade.");
        }

        return $next($request);
    }
}






