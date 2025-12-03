<?php

namespace App\Models;

use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Venda extends Model
{
    use HasFactory, BelongsToTenant, SoftDeletes;

    protected $table = 'vendas';

    // Status da venda
    const STATUS_PENDENTE = 'pendente';
    const STATUS_FINALIZADA = 'finalizada';
    const STATUS_CANCELADA = 'cancelada';

    // Tipos de venda
    const TIPO_BALCAO = 'balcao';
    const TIPO_DELIVERY = 'delivery';

    protected $fillable = [
        'tenant_id',
        'usuario_id',
        'cliente_id',
        'tipo',
        'status',
        'subtotal',
        'desconto',
        'taxa_entrega',
        'total',
        'observacoes',
        'motivo_cancelamento',
        'cancelado_por',
        'cancelado_em',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'desconto' => 'decimal:2',
        'taxa_entrega' => 'decimal:2',
        'total' => 'decimal:2',
        'cancelado_em' => 'datetime',
    ];

    /**
     * Relacionamento com usuário (vendedor)
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /**
     * Relacionamento com cliente
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    /**
     * Relacionamento com itens da venda
     */
    public function itens(): HasMany
    {
        return $this->hasMany(VendaItem::class, 'venda_id');
    }

    /**
     * Relacionamento com pagamentos
     */
    public function pagamentos(): HasMany
    {
        return $this->hasMany(VendaPagamento::class, 'venda_id');
    }

    /**
     * Usuário que cancelou a venda
     */
    public function canceladoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelado_por');
    }

    /**
     * Scope para vendas finalizadas
     */
    public function scopeFinalizadas($query)
    {
        return $query->where('status', self::STATUS_FINALIZADA);
    }

    /**
     * Scope para vendas pendentes
     */
    public function scopePendentes($query)
    {
        return $query->where('status', self::STATUS_PENDENTE);
    }

    /**
     * Scope para vendas canceladas
     */
    public function scopeCanceladas($query)
    {
        return $query->where('status', self::STATUS_CANCELADA);
    }

    /**
     * Scope para vendas do dia
     */
    public function scopeDoDia($query)
    {
        return $query->whereDate('created_at', today());
    }

    /**
     * Verifica se a venda está finalizada
     */
    public function isFinalizada(): bool
    {
        return $this->status === self::STATUS_FINALIZADA;
    }

    /**
     * Verifica se a venda está cancelada
     */
    public function isCancelada(): bool
    {
        return $this->status === self::STATUS_CANCELADA;
    }

    /**
     * Verifica se a venda está pendente
     */
    public function isPendente(): bool
    {
        return $this->status === self::STATUS_PENDENTE;
    }
}

