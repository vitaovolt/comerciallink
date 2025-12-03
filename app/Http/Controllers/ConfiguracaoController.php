<?php

namespace App\Http\Controllers;

use App\Core\Models\Module;
use App\Core\Models\Tenant;
use App\Core\Services\ConfiguracaoService;
use App\Core\Services\TenantService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ConfiguracaoController extends TenantController
{
    protected ConfiguracaoService $configuracaoService;

    public function __construct(ConfiguracaoService $configuracaoService)
    {
        $this->configuracaoService = $configuracaoService;
    }

    /**
     * Exibe a tela de configurações
     */
    public function index(): Response
    {
        $tenant = $this->getCurrentTenant();
        
        // Buscar todos os módulos disponíveis
        $modules = Module::active()->ordered()->get();
        
        // Buscar módulos ativos do tenant
        $tenantModules = $tenant->modules()
            ->withPivot('active', 'expires_at')
            ->get()
            ->map(function ($module) {
                return [
                    'id' => $module->id,
                    'slug' => $module->slug,
                    'name' => $module->name,
                    'description' => $module->description,
                    'icon' => $module->icon,
                    'active' => $module->pivot->active ?? false,
                    'expires_at' => $module->pivot->expires_at?->toISOString(),
                ];
            })
            ->values()
            ->all();

        // Buscar configurações do módulo de estoque
        $estoqueTipo = $this->configuracaoService->getEstoqueTipo();
        $estoqueConfigs = $this->configuracaoService->getAll('estoque');

        return Inertia::render('Configuracoes/Index', [
            'modules' => $modules,
            'tenantModules' => $tenantModules,
            'estoqueTipo' => $estoqueTipo,
            'estoqueConfigs' => $estoqueConfigs,
        ]);
    }

    /**
     * Ativa/desativa um módulo para o tenant
     */
    public function toggleModule(Request $request)
    {
        $validated = $request->validate([
            'module_id' => 'required|exists:modules,id',
            'active' => 'required|boolean',
        ]);

        $tenant = $this->getCurrentTenant();
        $module = Module::findOrFail($validated['module_id']);

        // Verificar se o tenant já tem o módulo
        $tenantModule = $tenant->tenantModules()
            ->where('module_id', $module->id)
            ->first();

        if ($tenantModule) {
            $tenantModule->update(['active' => $validated['active']]);
        } else {
            $tenant->modules()->attach($module->id, [
                'active' => $validated['active'],
                'expires_at' => null,
            ]);
        }

        return redirect()->route('configuracoes.index')
            ->with('success', "Módulo {$module->name} " . ($validated['active'] ? 'ativado' : 'desativado') . " com sucesso!");
    }

    /**
     * Atualiza configurações de um módulo
     */
    public function updateModuleConfig(Request $request, string $moduleSlug)
    {
        $validated = $request->validate([
            'configs' => 'required|array',
        ]);

        foreach ($validated['configs'] as $key => $value) {
            $this->configuracaoService->set(
                $key,
                $value['value'],
                $value['type'] ?? 'string',
                $moduleSlug,
                $value['description'] ?? null
            );
        }

        return redirect()->route('configuracoes.index')
            ->with('success', 'Configurações atualizadas com sucesso!');
    }

    /**
     * Atualiza o tipo de estoque
     */
    public function updateEstoqueTipo(Request $request)
    {
        $validated = $request->validate([
            'tipo' => 'required|in:comum,reservado',
        ]);

        $this->configuracaoService->setEstoqueTipo($validated['tipo']);

        return redirect()->route('configuracoes.index')
            ->with('success', 'Tipo de estoque atualizado com sucesso!');
    }
}
