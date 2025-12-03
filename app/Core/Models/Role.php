<?php

namespace App\Core\Models;

use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'name',
        'slug',
    ];

    protected $casts = [
        'tenant_id' => 'integer',
    ];

    /**
     * Boot do model
     */
    protected static function boot()
    {
        parent::boot();

        // Aplicar Global Scope para isolamento por tenant
        static::addGlobalScope('tenant', function ($query) {
            $tenantId = \App\Core\Services\TenantService::getCurrentTenantId();
            
            if ($tenantId !== null && !static::$disableTenantScope) {
                $query->where('roles.tenant_id', $tenantId);
            }
        });
    }

    /**
     * Relacionamento com usuários (many-to-many)
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(\App\Models\User::class, 'user_roles')
            ->withTimestamps();
    }

    /**
     * Relacionamento com permissões (many-to-many)
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permissions')
            ->withTimestamps();
    }

    /**
     * Verifica se a role tem uma permissão específica
     */
    public function hasPermission(string $permissionSlug): bool
    {
        return $this->permissions()
            ->where('slug', $permissionSlug)
            ->exists();
    }

    /**
     * Adiciona uma permissão à role
     */
    public function givePermission(string $permissionSlug): void
    {
        $permission = Permission::where('slug', $permissionSlug)->first();
        
        if ($permission && !$this->hasPermission($permissionSlug)) {
            $this->permissions()->attach($permission->id);
        }
    }

    /**
     * Remove uma permissão da role
     */
    public function revokePermission(string $permissionSlug): void
    {
        $permission = Permission::where('slug', $permissionSlug)->first();
        
        if ($permission) {
            $this->permissions()->detach($permission->id);
        }
    }

    /**
     * Sincroniza permissões da role
     */
    public function syncPermissions(array $permissionSlugs): void
    {
        $permissionIds = Permission::whereIn('slug', $permissionSlugs)
            ->pluck('id')
            ->toArray();
        
        $this->permissions()->sync($permissionIds);
    }
}







