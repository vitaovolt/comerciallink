<?php

namespace Database\Seeders;

use App\Core\Models\Module;
use App\Core\Models\Permission;
use App\Core\Models\Role;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Este seeder cria permissões globais e por módulo,
     * além de roles padrão (Admin, Gerente, Operador).
     * 
     * IMPORTANTE: Este seeder deve ser executado após o ModuleSeeder
     * e deve ser executado por tenant (cada tenant terá suas próprias roles e permissions).
     */
    public function run(): void
    {
        // Buscar módulos
        $modules = Module::all()->keyBy('slug');

        // ============================================
        // PERMISSÕES GLOBAIS (sem módulo)
        // ============================================
        $globalPermissions = [
            [
                'name' => 'Gerenciar Usuários',
                'slug' => 'users.manage',
                'description' => 'Pode criar, editar e excluir usuários',
            ],
            [
                'name' => 'Visualizar Usuários',
                'slug' => 'users.view',
                'description' => 'Pode visualizar lista de usuários',
            ],
            [
                'name' => 'Gerenciar Configurações',
                'slug' => 'settings.manage',
                'description' => 'Pode alterar configurações do sistema',
            ],
        ];

        foreach ($globalPermissions as $permission) {
            Permission::updateOrCreate(
                ['slug' => $permission['slug']],
                $permission
            );
        }

        // ============================================
        // PERMISSÕES POR MÓDULO
        // ============================================
        $modulePermissions = [
            // Dashboard
            'dashboard' => [
                ['name' => 'Visualizar Dashboard', 'slug' => 'dashboard.view', 'description' => 'Pode acessar o dashboard'],
            ],
            
            // Cadastros
            'cadastros' => [
                ['name' => 'Gerenciar Clientes', 'slug' => 'cadastros.clientes.manage', 'description' => 'Pode criar, editar e excluir clientes'],
                ['name' => 'Visualizar Clientes', 'slug' => 'cadastros.clientes.view', 'description' => 'Pode visualizar clientes'],
                ['name' => 'Gerenciar Produtos', 'slug' => 'cadastros.produtos.manage', 'description' => 'Pode criar, editar e excluir produtos'],
                ['name' => 'Visualizar Produtos', 'slug' => 'cadastros.produtos.view', 'description' => 'Pode visualizar produtos'],
                ['name' => 'Gerenciar Fornecedores', 'slug' => 'cadastros.fornecedores.manage', 'description' => 'Pode criar, editar e excluir fornecedores'],
                ['name' => 'Visualizar Fornecedores', 'slug' => 'cadastros.fornecedores.view', 'description' => 'Pode visualizar fornecedores'],
            ],
            
            // Caixa
            'caixa' => [
                ['name' => 'Abrir Caixa', 'slug' => 'caixa.abrir', 'description' => 'Pode abrir o caixa'],
                ['name' => 'Fechar Caixa', 'slug' => 'caixa.fechar', 'description' => 'Pode fechar o caixa'],
                ['name' => 'Realizar Sangria', 'slug' => 'caixa.sangria', 'description' => 'Pode realizar sangria'],
                ['name' => 'Realizar Suprimento', 'slug' => 'caixa.suprimento', 'description' => 'Pode realizar suprimento'],
                ['name' => 'Visualizar Caixa', 'slug' => 'caixa.view', 'description' => 'Pode visualizar informações do caixa'],
            ],
            
            // Estoque
            'estoque' => [
                ['name' => 'Gerenciar Estoque', 'slug' => 'estoque.manage', 'description' => 'Pode fazer entradas, saídas e ajustes'],
                ['name' => 'Visualizar Estoque', 'slug' => 'estoque.view', 'description' => 'Pode visualizar estoque'],
            ],
            
            // Pedidos
            'pedidos' => [
                ['name' => 'Criar Pedidos', 'slug' => 'pedidos.create', 'description' => 'Pode criar novos pedidos'],
                ['name' => 'Gerenciar Pedidos', 'slug' => 'pedidos.manage', 'description' => 'Pode editar e cancelar pedidos'],
                ['name' => 'Visualizar Pedidos', 'slug' => 'pedidos.view', 'description' => 'Pode visualizar pedidos'],
                ['name' => 'Alterar Status', 'slug' => 'pedidos.status', 'description' => 'Pode alterar status dos pedidos'],
            ],
            
            // PDV
            'pdv' => [
                ['name' => 'Acessar PDV', 'slug' => 'pdv.access', 'description' => 'Pode acessar o PDV'],
                ['name' => 'Realizar Vendas', 'slug' => 'pdv.vender', 'description' => 'Pode realizar vendas no PDV'],
            ],
            
            // Fiscal
            'fiscal' => [
                ['name' => 'Emitir Documentos', 'slug' => 'fiscal.emitir', 'description' => 'Pode emitir documentos fiscais'],
                ['name' => 'Cancelar Documentos', 'slug' => 'fiscal.cancelar', 'description' => 'Pode cancelar documentos fiscais'],
                ['name' => 'Visualizar Documentos', 'slug' => 'fiscal.view', 'description' => 'Pode visualizar documentos fiscais'],
            ],
            
            // Relatórios
            'relatorios' => [
                ['name' => 'Visualizar Relatórios', 'slug' => 'relatorios.view', 'description' => 'Pode visualizar relatórios'],
                ['name' => 'Exportar Relatórios', 'slug' => 'relatorios.exportar', 'description' => 'Pode exportar relatórios'],
            ],
        ];

        foreach ($modulePermissions as $moduleSlug => $permissions) {
            $module = $modules->get($moduleSlug);
            
            if (!$module) {
                $this->command->warn("Módulo '{$moduleSlug}' não encontrado. Pulando permissões...");
                continue;
            }

            foreach ($permissions as $permission) {
                Permission::updateOrCreate(
                    ['slug' => $permission['slug']],
                    [
                        'module_id' => $module->id,
                        'name' => $permission['name'],
                        'slug' => $permission['slug'],
                        'description' => $permission['description'],
                    ]
                );
            }
        }

        $this->command->info('Permissões criadas com sucesso!');
        $this->command->info('Total de permissões: ' . Permission::count());
    }

    /**
     * Cria roles padrão para um tenant específico
     * 
     * @param int $tenantId ID do tenant
     */
    public function createDefaultRoles(int $tenantId): void
    {
        // Role: Admin (tem todas as permissões)
        $adminRole = Role::updateOrCreate(
            [
                'tenant_id' => $tenantId,
                'slug' => 'admin',
            ],
            [
                'name' => 'Administrador',
            ]
        );

        // Role: Gerente (tem permissões de visualização e gestão, exceto configurações)
        $gerenteRole = Role::updateOrCreate(
            [
                'tenant_id' => $tenantId,
                'slug' => 'gerente',
            ],
            [
                'name' => 'Gerente',
            ]
        );

        // Role: Operador (tem permissões básicas de operação)
        $operadorRole = Role::updateOrCreate(
            [
                'tenant_id' => $tenantId,
                'slug' => 'operador',
            ],
            [
                'name' => 'Operador',
            ]
        );

        // Atribuir todas as permissões ao Admin
        $allPermissions = Permission::pluck('id')->toArray();
        $adminRole->permissions()->sync($allPermissions);

        // Atribuir permissões ao Gerente (todas exceto gerenciar usuários e configurações)
        $gerentePermissions = Permission::whereNotIn('slug', ['users.manage', 'settings.manage'])
            ->pluck('id')
            ->toArray();
        $gerenteRole->permissions()->sync($gerentePermissions);

        // Atribuir permissões básicas ao Operador
        $operadorPermissions = Permission::whereIn('slug', [
            'dashboard.view',
            'cadastros.clientes.view',
            'cadastros.produtos.view',
            'caixa.view',
            'estoque.view',
            'pedidos.create',
            'pedidos.view',
            'pdv.access',
            'pdv.vender',
        ])->pluck('id')->toArray();
        $operadorRole->permissions()->sync($operadorPermissions);

        $this->command->info("Roles padrão criadas para o tenant ID: {$tenantId}");
    }
}
