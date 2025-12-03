<?php

namespace App\Models;

use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstoqueMovimentacao extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'estoque_movimentacoes';

    protected $fillable = [
        'tenant_id',
        'produto_id',
        'usuario_id',
        'tipo',
        'quantidade',
        'valor_unitario',
        'origem',
        'origem_id',
        'destino',
        'destino_id',
        'estoque_anterior',
        'estoque_posterior',
        'observacoes',
    ];

    protected $casts = [
        'quantidade' => 'decimal:3',
        'valor_unitario' => 'decimal:2',
        'estoque_anterior' => 'decimal:3',
        'estoque_posterior' => 'decimal:3',
    ];

    /**
     * Tipos de movimentação
     */
    const TIPO_ENTRADA = 'entrada';
    const TIPO_SAIDA = 'saida';
    const TIPO_AJUSTE = 'ajuste';
    const TIPO_TRANSFERENCIA_ENTRADA = 'transferencia_entrada';
    const TIPO_TRANSFERENCIA_SAIDA = 'transferencia_saida';
    const TIPO_PERDA = 'perda';
    const TIPO_QUEBRA = 'quebra';

    /**
     * Relacionamento com produto
     */
    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class, 'produto_id');
    }

    /**
     * Relacionamento com usuário
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /**
     * Scope para movimentações de entrada
     */
    public function scopeEntradas($query)
    {
        return $query->whereIn('tipo', [
            self::TIPO_ENTRADA,
            self::TIPO_TRANSFERENCIA_ENTRADA,
        ]);
    }

    /**
     * Scope para movimentações de saída
     */
    public function scopeSaidas($query)
    {
        return $query->whereIn('tipo', [
            self::TIPO_SAIDA,
            self::TIPO_TRANSFERENCIA_SAIDA,
            self::TIPO_PERDA,
            self::TIPO_QUEBRA,
        ]);
    }

    /**
     * Scope para movimentações por produto
     */
    public function scopePorProduto($query, $produtoId)
    {
        return $query->where('produto_id', $produtoId);
    }

    /**
     * Scope para movimentações por tipo
     */
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }
}
