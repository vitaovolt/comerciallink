<?php

namespace App\Models;

use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Produto extends Model
{
    use HasFactory, BelongsToTenant, SoftDeletes;

    protected $table = 'produtos';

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
        'categoria_id',
        'nome',
        'descricao',
        'codigo',
        'codigo_barras',
        'unidade_medida',
        'marca',
        'modelo',
        'preco_custo',
        'preco_venda',
        'preco_promocional',
        'promocao_inicio',
        'promocao_fim',
        'estoque_atual',
        'estoque_minimo',
        'estoque_maximo',
        'controla_estoque',
        // Campos fiscais
        'ncm',
        'cest',
        'cfop',
        'origem',
        'cst_icms',
        'aliquota_icms',
        'cst_ipi',
        'aliquota_ipi',
        'cst_pis',
        'aliquota_pis',
        'cst_cofins',
        'aliquota_cofins',
        'tipo_produto',
        'tributado',
        // Status e controle
        'ativo',
        'destaque',
        'peso_gramas',
        'largura_cm',
        'altura_cm',
        'comprimento_cm',
        'observacoes',
    ];

    protected $casts = [
        'preco_custo' => 'decimal:2',
        'preco_venda' => 'decimal:2',
        'preco_promocional' => 'decimal:2',
        'estoque_atual' => 'decimal:3',
        'estoque_minimo' => 'decimal:3',
        'estoque_maximo' => 'decimal:3',
        'controla_estoque' => 'boolean',
        'aliquota_icms' => 'decimal:2',
        'aliquota_ipi' => 'decimal:2',
        'aliquota_pis' => 'decimal:2',
        'aliquota_cofins' => 'decimal:2',
        'origem' => 'integer',
        'tributado' => 'boolean',
        'ativo' => 'boolean',
        'destaque' => 'boolean',
        'promocao_inicio' => 'date',
        'promocao_fim' => 'date',
        'peso_gramas' => 'integer',
        'largura_cm' => 'integer',
        'altura_cm' => 'integer',
        'comprimento_cm' => 'integer',
    ];

    /**
     * Relacionamento com categoria
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }

    /**
     * Relacionamento com variações
     */
    public function variacoes(): HasMany
    {
        return $this->hasMany(ProdutoVariacao::class, 'produto_id');
    }

    /**
     * Relacionamento com imagens
     */
    public function imagens(): HasMany
    {
        return $this->hasMany(ProdutoImagem::class, 'produto_id')->orderBy('ordem');
    }

    /**
     * Relacionamento com movimentações de estoque
     */
    public function movimentacoes(): HasMany
    {
        return $this->hasMany(EstoqueMovimentacao::class, 'produto_id');
    }

    /**
     * Relacionamento com reservas de estoque
     */
    public function reservas(): HasMany
    {
        return $this->hasMany(EstoqueReserva::class, 'produto_id');
    }

    /**
     * Imagem principal
     */
    public function imagemPrincipal()
    {
        return $this->hasOne(ProdutoImagem::class, 'produto_id')
            ->where('principal', true)
            ->orderBy('ordem');
    }

    /**
     * Scope para buscar apenas produtos ativos
     */
    public function scopeAtivo($query)
    {
        return $query->where('ativo', true);
    }

    /**
     * Scope para buscar produtos em promoção
     */
    public function scopeEmPromocao($query)
    {
        $today = now()->toDateString();
        return $query->whereNotNull('preco_promocional')
            ->where('promocao_inicio', '<=', $today)
            ->where('promocao_fim', '>=', $today);
    }

    /**
     * Scope para buscar produtos com estoque baixo
     */
    public function scopeEstoqueBaixo($query)
    {
        return $query->where('controla_estoque', true)
            ->whereColumn('estoque_atual', '<=', 'estoque_minimo');
    }

    /**
     * Scope para buscar por nome ou código (busca parcial)
     */
    public function scopePorNomeOuCodigo($query, $termo)
    {
        return $query->where(function ($q) use ($termo) {
            $q->where('nome', 'like', "%{$termo}%")
              ->orWhere('codigo', 'like', "%{$termo}%")
              ->orWhere('codigo_barras', 'like', "%{$termo}%");
        });
    }

    /**
     * Scope para buscar por categoria
     */
    public function scopePorCategoria($query, $categoriaId)
    {
        return $query->where('categoria_id', $categoriaId);
    }

    /**
     * Verifica se o produto está em promoção
     */
    public function estaEmPromocao(): bool
    {
        if (!$this->preco_promocional) {
            return false;
        }

        $today = now()->toDateString();
        return $this->promocao_inicio <= $today && $this->promocao_fim >= $today;
    }

    /**
     * Retorna o preço atual (promocional se estiver em promoção, senão preço de venda)
     */
    public function getPrecoAtualAttribute(): float
    {
        return $this->estaEmPromocao() ? $this->preco_promocional : $this->preco_venda;
    }

    /**
     * Verifica se o estoque está baixo
     */
    public function estoqueEstaBaixo(): bool
    {
        if (!$this->controla_estoque) {
            return false;
        }

        return $this->estoque_atual <= $this->estoque_minimo;
    }

    /**
     * Verifica se há estoque disponível
     */
    public function temEstoque(float $quantidade = 1): bool
    {
        if (!$this->controla_estoque) {
            return true;
        }

        return $this->estoque_atual >= $quantidade;
    }
}


