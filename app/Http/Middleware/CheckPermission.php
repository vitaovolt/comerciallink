<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * Verifica se o usuário autenticado tem a permissão necessária.
     * 
     * Uso: Route::middleware(['auth', 'permission:nome.permissao'])->group(...)
     * 
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $permission  Nome da permissão (slug)
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Se for admin, permite acesso
        if ($user->is_admin) {
            return $next($request);
        }

        // Verifica se o usuário tem a permissão
        if (!$user->hasPermission($permission)) {
            abort(403, 'Você não tem permissão para acessar este recurso.');
        }

        return $next($request);
    }
}
