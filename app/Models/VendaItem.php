<?php

namespace App\Models;

use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendaItem extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'venda_itens';

    protected $fillable = [
        'tenant_id',
        'venda_id',
        'produto_id',
        'produto_nome',
        'produto_codigo',
        'quantidade',
        'preco_unitario',
        'desconto',
        'subtotal',
        'observacoes',
    ];

    protected $casts = [
        'quantidade' => 'decimal:3',
        'preco_unitario' => 'decimal:2',
        'desconto' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /**
     * Relacionamento com venda
     */
    public function venda(): BelongsTo
    {
        return $this->belongsTo(Venda::class, 'venda_id');
    }

    /**
     * Relacionamento com produto
     */
    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class, 'produto_id');
    }
}


