<?php

namespace App\Models;

use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstoqueReserva extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'estoque_reservas';

    protected $fillable = [
        'tenant_id',
        'produto_id',
        'origem_tipo',
        'origem_id',
        'quantidade',
        'status',
        'validade',
        'observacoes',
    ];

    protected $casts = [
        'quantidade' => 'decimal:3',
        'validade' => 'datetime',
    ];

    /**
     * Status da reserva
     */
    const STATUS_ATIVA = 'ativa';
    const STATUS_CONFIRMADA = 'confirmada';
    const STATUS_CANCELADA = 'cancelada';

    /**
     * Relacionamento com produto
     */
    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class, 'produto_id');
    }

    /**
     * Scope para reservas ativas
     */
    public function scopeAtivas($query)
    {
        return $query->where('status', self::STATUS_ATIVA)
            ->where(function ($q) {
                $q->whereNull('validade')
                  ->orWhere('validade', '>', now());
            });
    }

    /**
     * Scope para reservas por produto
     */
    public function scopePorProduto($query, $produtoId)
    {
        return $query->where('produto_id', $produtoId);
    }

    /**
     * Scope para reservas por origem
     */
    public function scopePorOrigem($query, $tipo, $id)
    {
        return $query->where('origem_tipo', $tipo)
            ->where('origem_id', $id);
    }

    /**
     * Verifica se a reserva está ativa
     */
    public function estaAtiva(): bool
    {
        if ($this->status !== self::STATUS_ATIVA) {
            return false;
        }

        if ($this->validade && $this->validade < now()) {
            return false;
        }

        return true;
    }
}
