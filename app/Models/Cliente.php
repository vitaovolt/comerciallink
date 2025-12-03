<?php

namespace App\Models;

use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cliente extends Model
{
    use HasFactory, BelongsToTenant, SoftDeletes;

    protected $table = 'clientes';

    /**
     * Boot do model - Aplica Global Scope para isolamento por tenant
     */
    protected static function boot()
    {
        parent::boot();

        // Aplicar Global Scope para filtrar por tenant_id
        static::addGlobalScope('tenant', function ($query) {
            $tenantId = \App\Core\Services\TenantService::getCurrentTenantId();
            
            if ($tenantId !== null) {
                $query->where('tenant_id', $tenantId);
            } else {
                // Se não houver tenant, retorna query vazia
                $query->whereRaw('1 = 0');
            }
        });
    }

    protected $fillable = [
        'tenant_id',
        'nome',
        'telefone',
        'email',
        'cpf',
        'endereco',
        'numero',
        'bairro',
        'cidade',
        'estado',
        'cep',
        'complemento',
        'observacoes',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    /**
     * Scope para buscar apenas clientes ativos
     */
    public function scopeAtivo($query)
    {
        return $query->where('ativo', true);
    }

    /**
     * Scope para buscar por nome (busca parcial)
     */
    public function scopePorNome($query, $nome)
    {
        return $query->where('nome', 'like', "%{$nome}%");
    }

    /**
     * Scope para buscar por email
     */
    public function scopePorEmail($query, $email)
    {
        return $query->where('email', $email);
    }

    /**
     * Scope para buscar por CPF
     */
    public function scopePorCpf($query, $cpf)
    {
        return $query->where('cpf', $cpf);
    }
}
