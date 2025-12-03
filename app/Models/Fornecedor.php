<?php

namespace App\Models;

use App\Core\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Fornecedor extends Model
{
    use HasFactory, BelongsToTenant, SoftDeletes;

    protected $table = 'fornecedores';

    protected $fillable = [
        'tenant_id',
        'nome',
        'nome_fantasia',
        'cnpj',
        'inscricao_estadual',
        'email',
        'telefone',
        'celular',
        'contato',
        'endereco',
        'numero',
        'bairro',
        'cidade',
        'estado',
        'cep',
        'complemento',
        'banco',
        'agencia',
        'conta',
        'tipo_conta',
        'pix',
        'observacoes',
        'ativo',
    ];

    protected $casts = [
        'ativo' => 'boolean',
    ];

    /**
     * Scope para buscar apenas fornecedores ativos
     */
    public function scopeAtivo($query)
    {
        return $query->where('ativo', true);
    }

    /**
     * Scope para buscar por nome (busca parcial)
     */
    public function scopePorNome($query, $nome)
    {
        return $query->where('nome', 'like', "%{$nome}%")
            ->orWhere('nome_fantasia', 'like', "%{$nome}%");
    }

    /**
     * Scope para buscar por email
     */
    public function scopePorEmail($query, $email)
    {
        return $query->where('email', $email);
    }

    /**
     * Scope para buscar por CNPJ
     */
    public function scopePorCnpj($query, $cnpj)
    {
        return $query->where('cnpj', $cnpj);
    }
}



