<?php

namespace App\Core\Services;

use App\Models\TenantConfiguration;
use Illuminate\Support\Facades\Log;

class ConfiguracaoService
{
    /**
     * Obtém uma configuração específica
     * 
     * @param string $key Chave da configuração (ex: 'estoque.tipo')
     * @param mixed $default Valor padrão se não encontrar
     * @param string|null $moduleSlug Slug do módulo (null para configurações globais)
     * @return mixed
     */
    public function get(string $key, $default = null, ?string $moduleSlug = null)
    {
        $tenantId = \App\Core\Services\TenantService::getCurrentTenantId();
        
        if (!$tenantId) {
            return $default;
        }

        $config = TenantConfiguration::forCurrentTenant()
            ->where('key', $key)
            ->when($moduleSlug, fn($q) => $q->where('module_slug', $moduleSlug))
            ->when(!$moduleSlug, fn($q) => $q->whereNull('module_slug'))
            ->first();

        return $config ? $config->value : $default;
    }

    /**
     * Define uma configuração
     * 
     * @param string $key Chave da configuração
     * @param mixed $value Valor da configuração
     * @param string $type Tipo (string, number, boolean, json)
     * @param string|null $moduleSlug Slug do módulo
     * @param string|null $description Descrição da configuração
     * @return TenantConfiguration
     */
    public function set(
        string $key,
        $value,
        string $type = TenantConfiguration::TYPE_STRING,
        ?string $moduleSlug = null,
        ?string $description = null
    ): TenantConfiguration {
        $tenantId = \App\Core\Services\TenantService::getCurrentTenantId();
        
        if (!$tenantId) {
            throw new \Exception('Nenhum tenant definido para esta requisição.');
        }

        $config = TenantConfiguration::forCurrentTenant()
            ->where('key', $key)
            ->when($moduleSlug, fn($q) => $q->where('module_slug', $moduleSlug))
            ->when(!$moduleSlug, fn($q) => $q->whereNull('module_slug'))
            ->first();

        if ($config) {
            $config->update([
                'value' => $value,
                'type' => $type,
                'description' => $description ?? $config->description,
            ]);
        } else {
            $config = TenantConfiguration::create([
                'tenant_id' => $tenantId,
                'module_slug' => $moduleSlug,
                'key' => $key,
                'value' => $value,
                'type' => $type,
                'description' => $description,
            ]);
        }

        Log::info('Configuração atualizada', [
            'tenant_id' => $tenantId,
            'key' => $key,
            'module_slug' => $moduleSlug,
        ]);

        return $config;
    }

    /**
     * Obtém todas as configurações de um módulo
     * 
     * @param string|null $moduleSlug Slug do módulo (null para globais)
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll(?string $moduleSlug = null)
    {
        return TenantConfiguration::forCurrentTenant()
            ->when($moduleSlug, fn($q) => $q->where('module_slug', $moduleSlug))
            ->when(!$moduleSlug, fn($q) => $q->whereNull('module_slug'))
            ->get();
    }

    /**
     * Remove uma configuração
     * 
     * @param string $key Chave da configuração
     * @param string|null $moduleSlug Slug do módulo
     * @return bool
     */
    public function remove(string $key, ?string $moduleSlug = null): bool
    {
        $config = TenantConfiguration::forCurrentTenant()
            ->where('key', $key)
            ->when($moduleSlug, fn($q) => $q->where('module_slug', $moduleSlug))
            ->when(!$moduleSlug, fn($q) => $q->whereNull('module_slug'))
            ->first();

        if ($config) {
            return $config->delete();
        }

        return false;
    }

    /**
     * Obtém o tipo de estoque configurado
     * 
     * @return string 'comum' ou 'reservado'
     */
    public function getEstoqueTipo(): string
    {
        return $this->get('estoque.tipo', 'comum', 'estoque');
    }

    /**
     * Define o tipo de estoque
     * 
     * @param string $tipo 'comum' ou 'reservado'
     * @return TenantConfiguration
     */
    public function setEstoqueTipo(string $tipo): TenantConfiguration
    {
        if (!in_array($tipo, ['comum', 'reservado'])) {
            throw new \InvalidArgumentException("Tipo de estoque inválido: {$tipo}");
        }

        return $this->set(
            'estoque.tipo',
            $tipo,
            TenantConfiguration::TYPE_STRING,
            'estoque',
            'Tipo de controle de estoque: comum ou reservado'
        );
    }
}

