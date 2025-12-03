<?php

namespace App\Core\Services;

use App\Core\Models\Tenant;
use Illuminate\Support\Facades\Auth;

class TenantService
{
    /**
     * O tenant atual da requisição
     */
    protected static ?Tenant $currentTenant = null;

    /**
     * Flag para evitar loop infinito ao buscar tenant durante Global Scope
     */
    protected static bool $isResolving = false;

    /**
     * Verifica se está resolvendo o tenant (para evitar loops)
     */
    public static function isResolving(): bool
    {
        return self::$isResolving;
    }

    /**
     * Define o tenant atual
     */
    public static function setCurrentTenant(?Tenant $tenant): void
    {
        self::$currentTenant = $tenant;
    }

    /**
     * Obtém o tenant atual
     */
    public static function getCurrentTenant(): ?Tenant
    {
        // Se já foi definido nesta requisição, retorna
        if (self::$currentTenant !== null) {
            return self::$currentTenant;
        }

        // Proteção contra loop infinito
        if (self::$isResolving) {
            return null;
        }

        // Tenta obter do usuário autenticado
        // IMPORTANTE: Buscar diretamente pelo ID para evitar loop infinito
        // Não usar Auth::user()->tenant pois isso dispara o Global Scope
        if (Auth::check()) {
            self::$isResolving = true;
            try {
                $user = Auth::user();
                if ($user && $user->tenant_id) {
                    // Buscar tenant diretamente sem passar pelo relacionamento do User
                    // para evitar que o Global Scope seja aplicado
                    self::$currentTenant = Tenant::find($user->tenant_id);
                    return self::$currentTenant;
                }
            } finally {
                self::$isResolving = false;
            }
        }

        return null;
    }

    /**
     * Obtém o ID do tenant atual
     */
    public static function getCurrentTenantId(): ?int
    {
        $tenant = self::getCurrentTenant();
        return $tenant?->id;
    }

    /**
     * Verifica se há um tenant atual definido
     */
    public static function hasCurrentTenant(): bool
    {
        return self::getCurrentTenant() !== null;
    }

    /**
     * Limpa o tenant atual (útil para testes ou logout)
     */
    public static function clearCurrentTenant(): void
    {
        self::$currentTenant = null;
    }

    /**
     * Verifica se o tenant fornecido é o tenant atual
     */
    public static function isCurrentTenant(Tenant|int $tenant): bool
    {
        $tenantId = $tenant instanceof Tenant ? $tenant->id : $tenant;
        $currentTenantId = self::getCurrentTenantId();

        return $currentTenantId !== null && $currentTenantId === $tenantId;
    }

    /**
     * Verifica se o ID fornecido pertence ao tenant atual
     */
    public static function belongsToCurrentTenant(int $tenantId): bool
    {
        return self::isCurrentTenant($tenantId);
    }
}

