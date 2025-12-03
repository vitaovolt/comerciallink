<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, BelongsToTenant;

    /**
     * Boot do model
     * 
     * IMPORTANTE: User model NÃO tem Global Scope automático
     * porque causa loop infinito durante autenticação.
     * O isolamento de usuários deve ser feito manualmente nos controllers
     * usando where('tenant_id', $tenantId) ou através do scopeForCurrentTenant().
     */
    protected static function boot()
    {
        parent::boot();
        
        // NÃO aplicar Global Scope aqui - causa loop durante autenticação
        // O isolamento será feito manualmente quando necessário
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'tenant_id',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    // O relacionamento tenant() já é fornecido pelo trait BelongsToTenant

    /**
     * Relacionamento com roles (many-to-many)
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(\App\Core\Models\Role::class, 'user_roles')
            ->withTimestamps();
    }

    /**
     * Verifica se o usuário tem uma role específica
     */
    public function hasRole(string $roleSlug): bool
    {
        return $this->roles()
            ->where('slug', $roleSlug)
            ->exists();
    }

    /**
     * Verifica se o usuário tem uma permissão específica
     * Verifica através das roles do usuário
     */
    public function hasPermission(string $permissionSlug): bool
    {
        // Se for admin, tem todas as permissões
        if ($this->is_admin) {
            return true;
        }

        return $this->roles()
            ->whereHas('permissions', function ($query) use ($permissionSlug) {
                $query->where('slug', $permissionSlug);
            })
            ->exists();
    }

    /**
     * Verifica se o usuário tem qualquer uma das permissões fornecidas
     */
    public function hasAnyPermission(array $permissionSlugs): bool
    {
        if ($this->is_admin) {
            return true;
        }

        foreach ($permissionSlugs as $permissionSlug) {
            if ($this->hasPermission($permissionSlug)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Verifica se o usuário tem todas as permissões fornecidas
     */
    public function hasAllPermissions(array $permissionSlugs): bool
    {
        if ($this->is_admin) {
            return true;
        }

        foreach ($permissionSlugs as $permissionSlug) {
            if (!$this->hasPermission($permissionSlug)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Adiciona uma role ao usuário
     */
    public function assignRole(string $roleSlug): void
    {
        $role = \App\Core\Models\Role::where('slug', $roleSlug)->first();
        
        if ($role && !$this->hasRole($roleSlug)) {
            $this->roles()->attach($role->id);
        }
    }

    /**
     * Remove uma role do usuário
     */
    public function removeRole(string $roleSlug): void
    {
        $role = \App\Core\Models\Role::where('slug', $roleSlug)->first();
        
        if ($role) {
            $this->roles()->detach($role->id);
        }
    }

    /**
     * Sincroniza roles do usuário
     */
    public function syncRoles(array $roleSlugs): void
    {
        $roleIds = \App\Core\Models\Role::whereIn('slug', $roleSlugs)
            ->pluck('id')
            ->toArray();
        
        $this->roles()->sync($roleIds);
    }
}
