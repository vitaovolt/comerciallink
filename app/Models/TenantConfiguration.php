<?php

namespace App\Models;

use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TenantConfiguration extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'tenant_configurations';

    protected $fillable = [
        'tenant_id',
        'module_slug',
        'key',
        'value',
        'type',
        'description',
    ];

    /**
     * Tipos de configuração
     */
    const TYPE_STRING = 'string';
    const TYPE_NUMBER = 'number';
    const TYPE_BOOLEAN = 'boolean';
    const TYPE_JSON = 'json';

    /**
     * Obtém o valor convertido conforme o tipo
     */
    public function getValueAttribute($value)
    {
        if ($value === null) {
            return null;
        }

        return match($this->type) {
            self::TYPE_BOOLEAN => filter_var($value, FILTER_VALIDATE_BOOLEAN),
            self::TYPE_NUMBER => is_numeric($value) ? (str_contains($value, '.') ? (float) $value : (int) $value) : $value,
            self::TYPE_JSON => json_decode($value, true),
            default => $value,
        };
    }

    /**
     * Define o valor convertendo para string conforme o tipo
     */
    public function setValueAttribute($value)
    {
        $this->attributes['value'] = match($this->type) {
            self::TYPE_JSON => json_encode($value),
            self::TYPE_BOOLEAN => $value ? '1' : '0',
            default => (string) $value,
        };
    }

    /**
     * Scope para configurações de um módulo específico
     */
    public function scopeForModule($query, string $moduleSlug)
    {
        return $query->where('module_slug', $moduleSlug);
    }

    /**
     * Scope para configurações globais
     */
    public function scopeGlobal($query)
    {
        return $query->whereNull('module_slug');
    }

    /**
     * Scope para uma chave específica
     */
    public function scopeForKey($query, string $key)
    {
        return $query->where('key', $key);
    }
}
