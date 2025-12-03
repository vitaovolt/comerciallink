<?php

namespace Database\Seeders;

use App\Core\Models\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $modules = [
            [
                'name' => 'Dashboard',
                'slug' => 'dashboard',
                'description' => 'Painel principal com visão geral do sistema',
                'icon' => 'home',
                'order' => 1,
                'active' => true,
            ],
            [
                'name' => 'Cadastros',
                'slug' => 'cadastros',
                'description' => 'Módulo de cadastros básicos (Clientes, Produtos, Fornecedores)',
                'icon' => 'user-group',
                'order' => 2,
                'active' => true,
            ],
            [
                'name' => 'Caixa',
                'slug' => 'caixa',
                'description' => 'Controle de caixa com abertura, fechamento e movimentações',
                'icon' => 'currency-dollar',
                'order' => 3,
                'active' => true,
            ],
            [
                'name' => 'Estoque',
                'slug' => 'estoque',
                'description' => 'Controle de estoque com movimentações e alertas',
                'icon' => 'cube',
                'order' => 4,
                'active' => true,
            ],
            [
                'name' => 'Pedidos',
                'slug' => 'pedidos',
                'description' => 'Gestão de pedidos (balcão e delivery)',
                'icon' => 'clipboard-document-list',
                'order' => 5,
                'active' => true,
            ],
            [
                'name' => 'PDV',
                'slug' => 'pdv',
                'description' => 'Ponto de venda com scanner de código de barras',
                'icon' => 'shopping-cart',
                'order' => 6,
                'active' => true,
            ],
            [
                'name' => 'Fiscal',
                'slug' => 'fiscal',
                'description' => 'Emissão de documentos fiscais (NFe, NFCe)',
                'icon' => 'document-text',
                'order' => 7,
                'active' => true,
            ],
            [
                'name' => 'Relatórios',
                'slug' => 'relatorios',
                'description' => 'Relatórios gerenciais e operacionais',
                'icon' => 'chart-bar',
                'order' => 8,
                'active' => true,
            ],
        ];

        foreach ($modules as $module) {
            Module::updateOrCreate(
                ['slug' => $module['slug']],
                $module
            );
        }

        $this->command->info('Módulos criados com sucesso!');
    }
}
