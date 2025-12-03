<?php

namespace App\Http\Middleware;

use App\Core\Services\SubscriptionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSubscription
{
    protected SubscriptionService $subscriptionService;

    public function __construct(SubscriptionService $subscriptionService)
    {
        $this->subscriptionService = $subscriptionService;
    }

    /**
     * Handle an incoming request.
     *
     * Verifica se o tenant tem assinatura ativa ou trial válido.
     * Bloqueia acesso se assinatura expirou.
     * 
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $tenant = $user->tenant;

        if (!$tenant) {
            abort(403, 'Tenant não encontrado.');
        }

        // Verificar se tenant está ativo (tem trial ou assinatura ativa)
        if (!$this->subscriptionService->isTenantActive($tenant)) {
            // Se já está na página de assinatura expirada, permitir acesso
            if ($request->routeIs('subscription.expired')) {
                return $next($request);
            }
            
            // Redirecionar para página de assinatura expirada
            return redirect()->route('subscription.expired')
                ->with('error', 'Sua assinatura expirou. Renove sua assinatura para continuar usando o sistema.');
        }

        return $next($request);
    }
}
