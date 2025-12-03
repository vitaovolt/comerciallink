<?php

namespace App\Models;

use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendaPagamento extends Model
{
    use HasFactory, BelongsToTenant;

    protected $table = 'venda_pagamentos';

    // Formas de pagamento
    const FORMA_DINHEIRO = 'dinheiro';
    const FORMA_CARTAO_DEBITO = 'cartao_debito';
    const FORMA_CARTAO_CREDITO = 'cartao_credito';
    const FORMA_PIX = 'pix';
    const FORMA_DEBITO_CONTA = 'debito_conta';

    protected $fillable = [
        'tenant_id',
        'venda_id',
        'forma_pagamento',
        'valor',
        'parcelas',
        'valor_recebido',
        'troco',
        'observacoes',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'parcelas' => 'integer',
        'valor_recebido' => 'decimal:2',
        'troco' => 'decimal:2',
    ];

    /**
     * Relacionamento com venda
     */
    public function venda(): BelongsTo
    {
        return $this->belongsTo(Venda::class, 'venda_id');
    }

    /**
     * Retorna o nome formatado da forma de pagamento
     */
    public function getFormaPagamentoNomeAttribute(): string
    {
        return match($this->forma_pagamento) {
            self::FORMA_DINHEIRO => 'Dinheiro',
            self::FORMA_CARTAO_DEBITO => 'Cartão de Débito',
            self::FORMA_CARTAO_CREDITO => 'Cartão de Crédito',
            self::FORMA_PIX => 'PIX',
            self::FORMA_DEBITO_CONTA => 'Débito em Conta',
            default => $this->forma_pagamento,
        };
    }
}


