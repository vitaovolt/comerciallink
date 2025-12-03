<?php

namespace App\Models;

use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inventario extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'inventarios';

    protected $fillable = [
        'tenant_id',
        'usuario_id',
        'data',
        'status',
        'observacoes',
        'data_abertura',
        'data_fechamento',
    ];

    protected $casts = [
        'data' => 'date',
        'data_abertura' => 'datetime',
        'data_fechamento' => 'datetime',
    ];

    /**
     * Status do inventário
     */
    const STATUS_ABERTO = 'aberto';
    const STATUS_EM_ANDAMENTO = 'em_andamento';
    const STATUS_FINALIZADO = 'finalizado';
    const STATUS_CANCELADO = 'cancelado';

    /**
     * Relacionamento com usuário
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /**
     * Relacionamento com itens do inventário
     */
    public function itens(): HasMany
    {
        return $this->hasMany(InventarioItem::class, 'inventario_id');
    }

    /**
     * Scope para inventários abertos
     */
    public function scopeAbertos($query)
    {
        return $query->where('status', self::STATUS_ABERTO);
    }

    /**
     * Scope para inventários finalizados
     */
    public function scopeFinalizados($query)
    {
        return $query->where('status', self::STATUS_FINALIZADO);
    }

    /**
     * Verifica se o inventário está aberto
     */
    public function estaAberto(): bool
    {
        return $this->status === self::STATUS_ABERTO || $this->status === self::STATUS_EM_ANDAMENTO;
    }

    /**
     * Verifica se o inventário está finalizado
     */
    public function estaFinalizado(): bool
    {
        return $this->status === self::STATUS_FINALIZADO;
    }
}
