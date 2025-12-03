<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CleanTestData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'clean:test-data 
                            {--force : Executar sem confirmação}
                            {--keep-admin : Manter usuário admin padrão (se existir)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Limpa todos os dados de teste: usuários, tenants, subscriptions, roles, etc.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->option('force')) {
            if (!$this->confirm('⚠️  ATENÇÃO: Isso irá deletar TODOS os usuários, tenants, subscriptions e dados relacionados. Continuar?')) {
                $this->info('Operação cancelada.');
                return 0;
            }
        }

        $this->info('🧹 Iniciando limpeza de dados de teste...');
        $this->newLine();

        try {
            DB::beginTransaction();

            // Contar registros antes
            $counts = $this->countRecords();

            // 1. Limpar tabelas pivot primeiro (sem foreign keys)
            $this->info('1️⃣  Limpando tabelas pivot...');
            $this->cleanPivotTables();
            $this->info('   ✅ Tabelas pivot limpas');

            // 2. Limpar roles (tem tenant_id)
            $this->info('2️⃣  Limpando roles...');
            $this->cleanRoles();
            $this->info('   ✅ Roles limpas');

            // 3. Limpar subscriptions (tem tenant_id)
            $this->info('3️⃣  Limpando subscriptions...');
            $this->cleanSubscriptions();
            $this->info('   ✅ Subscriptions limpas');

            // 4. Limpar tenant_modules (pivot)
            $this->info('4️⃣  Limpando tenant_modules...');
            $this->cleanTenantModules();
            $this->info('   ✅ Tenant modules limpos');

            // 5. Limpar users (tem tenant_id)
            $this->info('5️⃣  Limpando users...');
            $this->cleanUsers();
            $this->info('   ✅ Users limpos');

            // 6. Limpar tenants
            $this->info('6️⃣  Limpando tenants...');
            $this->cleanTenants();
            $this->info('   ✅ Tenants limpos');

            // 7. Limpar sessions e password_reset_tokens
            $this->info('7️⃣  Limpando sessions e tokens...');
            $this->cleanSessionsAndTokens();
            $this->info('   ✅ Sessions e tokens limpos');

            DB::commit();

            $this->newLine();
            $this->info('✅ Limpeza concluída com sucesso!');
            $this->newLine();

            // Mostrar resumo
            $this->showSummary($counts);

            return 0;
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('❌ Erro durante a limpeza: ' . $e->getMessage());
            $this->error($e->getTraceAsString());
            return 1;
        }
    }

    /**
     * Contar registros antes da limpeza
     */
    protected function countRecords(): array
    {
        return [
            'tenants' => DB::table('tenants')->count(),
            'users' => DB::table('users')->count(),
            'subscriptions' => DB::table('subscriptions')->count(),
            'roles' => DB::table('roles')->count(),
            'tenant_modules' => DB::table('tenant_modules')->count(),
            'user_roles' => DB::table('user_roles')->count(),
            'role_permissions' => DB::table('role_permissions')->count(),
            'sessions' => DB::table('sessions')->count(),
            'password_reset_tokens' => DB::table('password_reset_tokens')->count(),
        ];
    }

    /**
     * Limpar tabelas pivot
     */
    protected function cleanPivotTables(): void
    {
        if (Schema::hasTable('user_roles')) {
            DB::table('user_roles')->truncate();
        }

        if (Schema::hasTable('role_permissions')) {
            DB::table('role_permissions')->truncate();
        }
    }

    /**
     * Limpar roles
     */
    protected function cleanRoles(): void
    {
        if (Schema::hasTable('roles')) {
            DB::table('roles')->delete();
        }
    }

    /**
     * Limpar subscriptions
     */
    protected function cleanSubscriptions(): void
    {
        if (Schema::hasTable('subscriptions')) {
            DB::table('subscriptions')->delete();
        }
    }

    /**
     * Limpar tenant_modules
     */
    protected function cleanTenantModules(): void
    {
        if (Schema::hasTable('tenant_modules')) {
            DB::table('tenant_modules')->delete();
        }
    }

    /**
     * Limpar users
     */
    protected function cleanUsers(): void
    {
        if (Schema::hasTable('users')) {
            // Se --keep-admin, manter usuário admin padrão (se existir)
            if ($this->option('keep-admin')) {
                // Tentar manter usuário com email 'admin@admin.com' ou similar
                $adminUser = DB::table('users')
                    ->where('email', 'admin@admin.com')
                    ->orWhere('is_admin', true)
                    ->whereNull('tenant_id')
                    ->first();

                if ($adminUser) {
                    DB::table('users')
                        ->where('id', '!=', $adminUser->id)
                        ->delete();
                    $this->line('   ℹ️  Usuário admin mantido: ' . $adminUser->email);
                } else {
                    DB::table('users')->delete();
                }
            } else {
                DB::table('users')->delete();
            }
        }
    }

    /**
     * Limpar tenants
     */
    protected function cleanTenants(): void
    {
        if (Schema::hasTable('tenants')) {
            DB::table('tenants')->delete();
        }
    }

    /**
     * Limpar sessions e password_reset_tokens
     */
    protected function cleanSessionsAndTokens(): void
    {
        if (Schema::hasTable('sessions')) {
            DB::table('sessions')->truncate();
        }

        if (Schema::hasTable('password_reset_tokens')) {
            DB::table('password_reset_tokens')->truncate();
        }
    }

    /**
     * Mostrar resumo da limpeza
     */
    protected function showSummary(array $counts): void
    {
        $this->info('📊 Resumo da limpeza:');
        $this->table(
            ['Tabela', 'Registros Removidos'],
            [
                ['Tenants', $counts['tenants']],
                ['Users', $counts['users']],
                ['Subscriptions', $counts['subscriptions']],
                ['Roles', $counts['roles']],
                ['Tenant Modules', $counts['tenant_modules']],
                ['User Roles', $counts['user_roles']],
                ['Role Permissions', $counts['role_permissions']],
                ['Sessions', $counts['sessions']],
                ['Password Reset Tokens', $counts['password_reset_tokens']],
            ]
        );
    }
}






