<?php

namespace App\Http\Requests;

use App\Models\EstoqueMovimentacao;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEstoqueMovimentacaoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Autorização é feita pelo middleware de autenticação
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'produto_id' => [
                'required',
                'integer',
                Rule::exists('produtos', 'id')->where(function ($query) {
                    return $query->where('tenant_id', auth()->user()->tenant_id);
                }),
            ],
            'tipo' => [
                'required',
                'string',
                Rule::in([
                    EstoqueMovimentacao::TIPO_ENTRADA,
                    EstoqueMovimentacao::TIPO_SAIDA,
                    EstoqueMovimentacao::TIPO_AJUSTE,
                    EstoqueMovimentacao::TIPO_TRANSFERENCIA_ENTRADA,
                    EstoqueMovimentacao::TIPO_TRANSFERENCIA_SAIDA,
                    EstoqueMovimentacao::TIPO_PERDA,
                    EstoqueMovimentacao::TIPO_QUEBRA,
                ]),
            ],
            'quantidade' => ['required', 'numeric', 'min:0.001'],
            'valor_unitario' => ['nullable', 'numeric', 'min:0'],
            'origem' => ['nullable', 'string', 'max:50'],
            'origem_id' => ['nullable', 'integer'],
            'destino' => ['nullable', 'string', 'max:50'],
            'destino_id' => ['nullable', 'integer'],
            'observacoes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'produto_id.required' => 'O produto é obrigatório.',
            'produto_id.exists' => 'O produto selecionado não existe.',
            'tipo.required' => 'O tipo de movimentação é obrigatório.',
            'tipo.in' => 'O tipo de movimentação selecionado é inválido.',
            'quantidade.required' => 'A quantidade é obrigatória.',
            'quantidade.numeric' => 'A quantidade deve ser um número.',
            'quantidade.min' => 'A quantidade deve ser maior que zero.',
            'valor_unitario.numeric' => 'O valor unitário deve ser um número.',
            'valor_unitario.min' => 'O valor unitário não pode ser negativo.',
        ];
    }
}
