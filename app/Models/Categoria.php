<?php

namespace App\Models;

use App\Core\Traits\BelongsToTenant;
use App\Core\Services\TenantService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;

class Categoria extends Model
{
    use HasFactory, BelongsToTenant, SoftDeletes;

    protected $table = 'categorias';

    /**
     * Boot do model - Aplica Global Scope para isolamento por tenant
     */
    protected static function boot()
    {
        parent::boot();

        // Aplicar Global Scope para filtrar por tenant_id
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (TenantService::hasCurrentTenant()) {
                $builder->where('tenant_id', TenantService::getCurrentTenantId());
            }
        });
    }

    protected $fillable = [
        'tenant_id',
        'nome',
        'slug',
        'parent_id',
        'ordem',
        'descricao',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
        'ordem' => 'integer',
    ];

    /**
     * Relacionamento com categoria pai (subcategoria)
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'parent_id');
    }

    /**
     * Relacionamento com subcategorias
     */
    public function children(): HasMany
    {
        return $this->hasMany(Categoria::class, 'parent_id')->orderBy('ordem');
    }

    /**
     * Relacionamento com produtos
     */
    public function produtos(): HasMany
    {
        return $this->hasMany(Produto::class, 'categoria_id');
    }

    /**
     * Scope para buscar apenas categorias ativas
     */
    public function scopeAtivo($query)
    {
        return $query->where('ativo', true);
    }

    /**
     * Scope para buscar apenas categorias principais (sem pai)
     */
    public function scopePrincipais($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope para buscar por nome (busca parcial)
     */
    public function scopePorNome($query, $nome)
    {
        return $query->where('nome', 'like', "%{$nome}%");
    }
}



