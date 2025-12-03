<?php

namespace App\Models;

use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventarioItem extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'inventario_itens';

    protected $fillable = [
        'tenant_id',
        'inventario_id',
        'produto_id',
        'quantidade_sistema',
        'quantidade_fisica',
        'diferenca',
        'observacoes',
    ];

    protected $casts = [
        'quantidade_sistema' => 'decimal:3',
        'quantidade_fisica' => 'decimal:3',
        'diferenca' => 'decimal:3',
    ];

    /**
     * Relacionamento com inventário
     */
    public function inventario(): BelongsTo
    {
        return $this->belongsTo(Inventario::class, 'inventario_id');
    }

    /**
     * Relacionamento com produto
     */
    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class, 'produto_id');
    }

    /**
     * Calcula a diferença automaticamente
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($item) {
            $item->diferenca = $item->quantidade_fisica - $item->quantidade_sistema;
        });
    }
}
