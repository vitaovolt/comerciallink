<?php

namespace App\Models;

use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProdutoVariacao extends Model
{
    use HasFactory, BelongsToTenant, SoftDeletes;

    protected $table = 'produto_variacoes';

    protected $fillable = [
        'tenant_id',
        'produto_id',
        'nome',
        'codigo',
        'codigo_barras',
        'preco_adicional',
        'estoque_atual',
        'ativo',
        'ordem',
    ];

    protected $casts = [
        'preco_adicional' => 'decimal:2',
        'estoque_atual' => 'decimal:3',
        'ativo' => 'boolean',
        'ordem' => 'integer',
    ];

    /**
     * Relacionamento com produto
     */
    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class, 'produto_id');
    }

    /**
     * Scope para buscar apenas variações ativas
     */
    public function scopeAtivo($query)
    {
        return $query->where('ativo', true);
    }
}



