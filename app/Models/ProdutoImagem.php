<?php

namespace App\Models;

use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProdutoImagem extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'produto_imagens';

    protected $fillable = [
        'tenant_id',
        'produto_id',
        'url',
        'tipo',
        'ordem',
        'principal',
        'descricao',
    ];

    protected $casts = [
        'principal' => 'boolean',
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
     * Scope para buscar apenas imagens principais
     */
    public function scopePrincipal($query)
    {
        return $query->where('principal', true);
    }
}



