<?php

namespace App\Core\Traits;

use App\Core\Models\Tenant;
use App\Core\Services\TenantService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToTenant
{
    /**
     * Flag estática para desabilitar o Global Scope temporariamente
     * Útil durante autenticação ou operações administrativas
     */
    protected static bool $disableTenantScope = false;

    /**
     * Boot the trait
     */
    protected static function bootBelongsToTenant(): void
    {
        // NÃO aplicar Global Scope automaticamente aqui
        // O Global Scope será aplicado no boot() do model se necessário
        // Isso evita problemas durante autenticação

        // Ao criar, definir tenant_id automaticamente
        static::creating(function ($model) {
            $tenantId = TenantService::getCurrentTenantId();
            
            if ($tenantId !== null && !$model->tenant_id) {
                $model->tenant_id = $tenantId;
            }
        });
    }

    /**
     * Relacionamento com tenant
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Scope para buscar sem filtro de tenant (usar com cuidado!)
     * Útil para operações administrativas ou super-admin
     */
    public function scopeWithoutTenantScope(Builder $query): Builder
    {
        return $query->withoutGlobalScope('tenant');
    }

    /**
     * Desabilita temporariamente o Global Scope para esta classe
     * Útil durante autenticação
     */
    public static function disableTenantScope(): void
    {
        static::$disableTenantScope = true;
    }

    /**
     * Reabilita o Global Scope para esta classe
     */
    public static function enableTenantScope(): void
    {
        static::$disableTenantScope = false;
    }

    /**
     * Scope para buscar apenas do tenant atual
     */
    public function scopeForCurrentTenant(Builder $query): Builder
    {
        $tenantId = TenantService::getCurrentTenantId();
        
        if ($tenantId !== null) {
            return $query->where('tenant_id', $tenantId);
        }
        
        return $query->whereRaw('1 = 0'); // Retorna vazio se não houver tenant
    }

    /**
     * Verifica se o modelo pertence ao tenant atual
     */
    public function belongsToCurrentTenant(): bool
    {
        return TenantService::isCurrentTenant($this->tenant_id);
    }
}

