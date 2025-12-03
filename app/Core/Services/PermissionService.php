<?php

namespace App\Core\Services;

use App\Core\Models\Permission;
use App\Core\Models\Role;
use App\Models\User;

class PermissionService
{
    /**
     * Verifica se o usuário tem uma permissão específica
     */
    public static function userHasPermission(User $user, string $permissionSlug): bool
    {
        return $user->hasPermission($permissionSlug);
    }

    /**
     * Verifica se o usuário tem uma role específica
     */
    public static function userHasRole(User $user, string $roleSlug): bool
    {
        return $user->hasRole($roleSlug);
    }

    /**
     * Obtém todas as permissões do usuário (através das roles)
     */
    public static function getUserPermissions(User $user): array
    {
        if ($user->is_admin) {
            // Admin tem todas as permissões
            return Permission::pluck('slug')->toArray();
        }

        return $user->roles()
            ->with('permissions')
            ->get()
            ->pluck('permissions')
            ->flatten()
            ->pluck('slug')
            ->unique()
            ->toArray();
    }

    /**
     * Obtém todas as roles do usuário
     */
    public static function getUserRoles(User $user): array
    {
        return $user->roles()
            ->pluck('slug')
            ->toArray();
    }

    /**
     * Cria uma nova role para o tenant atual
     */
    public static function createRole(string $name, string $slug, array $permissionSlugs = []): Role
    {
        $tenantId = TenantService::getCurrentTenantId();
        
        if (!$tenantId) {
            throw new \Exception('Tenant não encontrado');
        }

        $role = Role::create([
            'tenant_id' => $tenantId,
            'name' => $name,
            'slug' => $slug,
        ]);

        if (!empty($permissionSlugs)) {
            $role->syncPermissions($permissionSlugs);
        }

        return $role;
    }

    /**
     * Cria uma nova permissão
     */
    public static function createPermission(string $name, string $slug, ?string $description = null, ?int $moduleId = null): Permission
    {
        return Permission::create([
            'module_id' => $moduleId,
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
        ]);
    }

    /**
     * Atribui uma role a um usuário
     */
    public static function assignRoleToUser(User $user, string $roleSlug): void
    {
        $user->assignRole($roleSlug);
    }

    /**
     * Remove uma role de um usuário
     */
    public static function removeRoleFromUser(User $user, string $roleSlug): void
    {
        $user->removeRole($roleSlug);
    }

    /**
     * Sincroniza roles de um usuário
     */
    public static function syncUserRoles(User $user, array $roleSlugs): void
    {
        $user->syncRoles($roleSlugs);
    }

    /**
     * Adiciona uma permissão a uma role
     */
    public static function givePermissionToRole(Role $role, string $permissionSlug): void
    {
        $role->givePermission($permissionSlug);
    }

    /**
     * Remove uma permissão de uma role
     */
    public static function revokePermissionFromRole(Role $role, string $permissionSlug): void
    {
        $role->revokePermission($permissionSlug);
    }

    /**
     * Sincroniza permissões de uma role
     */
    public static function syncRolePermissions(Role $role, array $permissionSlugs): void
    {
        $role->syncPermissions($permissionSlugs);
    }
}







