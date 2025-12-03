<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProdutoRequest extends FormRequest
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
        $produtoId = $this->route('produto')->id ?? null;

        return [
            // Dados básicos
            'nome' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string'],
            'categoria_id' => [
                'nullable',
                Rule::exists('categorias', 'id')->where(function ($query) {
                    return $query->where('tenant_id', auth()->user()->tenant_id);
                }),
            ],
            'codigo' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('produtos', 'codigo')
                    ->where(function ($query) {
                        return $query->where('tenant_id', auth()->user()->tenant_id);
                    })
                    ->ignore($produtoId),
            ],
            'codigo_barras' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('produtos', 'codigo_barras')
                    ->where(function ($query) {
                        return $query->where('tenant_id', auth()->user()->tenant_id);
                    })
                    ->ignore($produtoId),
            ],
            'unidade_medida' => ['nullable', 'string', 'max:10', 'in:UN,KG,LT,MT,M2,M3,PC,CT,CX,FD,RL,GL'],
            'marca' => ['nullable', 'string', 'max:255'],
            'modelo' => ['nullable', 'string', 'max:255'],
            
            // Preços
            'preco_custo' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'preco_venda' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'preco_promocional' => ['nullable', 'numeric', 'min:0', 'max:99999999.99'],
            'promocao_inicio' => ['nullable', 'date'],
            'promocao_fim' => ['nullable', 'date', 'after_or_equal:promocao_inicio'],
            
            // Estoque
            'estoque_atual' => ['nullable', 'numeric', 'min:0'],
            'estoque_minimo' => ['nullable', 'numeric', 'min:0'],
            'estoque_maximo' => ['nullable', 'numeric', 'min:0', 'gte:estoque_minimo'],
            'controla_estoque' => ['nullable', 'boolean'],
            
            // Campos fiscais
            'ncm' => [
                'nullable',
                'string',
                'size:8',
                function ($attribute, $value, $fail) {
                    if ($value && !$this->validarNcm($value)) {
                        $fail('O NCM informado é inválido. Deve conter 8 dígitos numéricos.');
                    }
                },
            ],
            'cest' => [
                'nullable',
                'string',
                'size:7',
                function ($attribute, $value, $fail) {
                    if ($value && !$this->validarCest($value)) {
                        $fail('O CEST informado é inválido. Deve conter 7 dígitos numéricos.');
                    }
                },
            ],
            'cfop' => [
                'nullable',
                'string',
                'size:4',
                function ($attribute, $value, $fail) {
                    if ($value && !$this->validarCfop($value)) {
                        $fail('O CFOP informado é inválido. Deve conter 4 dígitos numéricos.');
                    }
                },
            ],
            'origem' => ['nullable', 'integer', 'in:0,1,2,3,4,5,6,7,8'],
            'cst_icms' => ['nullable', 'string', 'max:3'],
            'aliquota_icms' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'cst_ipi' => ['nullable', 'string', 'max:2'],
            'aliquota_ipi' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'cst_pis' => ['nullable', 'string', 'max:2'],
            'aliquota_pis' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'cst_cofins' => ['nullable', 'string', 'max:2'],
            'aliquota_cofins' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'tipo_produto' => ['nullable', 'string', 'in:PRODUTO,SERVICO'],
            'tributado' => ['nullable', 'boolean'],
            
            // Status e controle
            'ativo' => ['nullable', 'boolean'],
            'destaque' => ['nullable', 'boolean'],
            'peso_gramas' => ['nullable', 'integer', 'min:0'],
            'largura_cm' => ['nullable', 'integer', 'min:0'],
            'altura_cm' => ['nullable', 'integer', 'min:0'],
            'comprimento_cm' => ['nullable', 'integer', 'min:0'],
            'observacoes' => ['nullable', 'string'],
            
            // Variações
            'variacoes' => ['nullable', 'array'],
            'variacoes.*.id' => ['nullable', 'integer'],
            'variacoes.*.nome' => ['required_with:variacoes', 'string', 'max:255'],
            'variacoes.*.codigo' => ['nullable', 'string', 'max:50'],
            'variacoes.*.codigo_barras' => ['nullable', 'string', 'max:50'],
            'variacoes.*.preco_adicional' => ['nullable', 'numeric', 'min:0'],
            'variacoes.*.estoque_atual' => ['nullable', 'numeric', 'min:0'],
            'variacoes.*.ativo' => ['nullable', 'boolean'],
            'variacoes.*.ordem' => ['nullable', 'integer', 'min:0'],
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
            'nome.required' => 'O nome é obrigatório.',
            'preco_venda.required' => 'O preço de venda é obrigatório.',
            'preco_venda.numeric' => 'O preço de venda deve ser um número válido.',
            'preco_venda.min' => 'O preço de venda não pode ser negativo.',
            'codigo.unique' => 'Este código já está cadastrado.',
            'codigo_barras.unique' => 'Este código de barras já está cadastrado.',
            'categoria_id.exists' => 'A categoria selecionada não existe.',
            'promocao_fim.after_or_equal' => 'A data de fim da promoção deve ser igual ou posterior à data de início.',
            'estoque_maximo.gte' => 'O estoque máximo deve ser maior ou igual ao estoque mínimo.',
            'unidade_medida.in' => 'A unidade de medida selecionada é inválida.',
            'origem.in' => 'A origem selecionada é inválida. Deve ser um valor entre 0 e 8.',
            'tipo_produto.in' => 'O tipo de produto deve ser PRODUTO ou SERVICO.',
        ];
    }

    /**
     * Valida NCM (8 dígitos numéricos)
     */
    private function validarNcm(string $ncm): bool
    {
        $ncm = preg_replace('/[^0-9]/', '', $ncm);
        return strlen($ncm) == 8;
    }

    /**
     * Valida CEST (7 dígitos numéricos)
     */
    private function validarCest(string $cest): bool
    {
        $cest = preg_replace('/[^0-9]/', '', $cest);
        return strlen($cest) == 7;
    }

    /**
     * Valida CFOP (4 dígitos numéricos)
     */
    private function validarCfop(string $cfop): bool
    {
        $cfop = preg_replace('/[^0-9]/', '', $cfop);
        return strlen($cfop) == 4;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Limpar campos fiscais antes da validação
        if ($this->has('ncm')) {
            $this->merge([
                'ncm' => preg_replace('/[^0-9]/', '', $this->ncm),
            ]);
        }

        if ($this->has('cest')) {
            $this->merge([
                'cest' => preg_replace('/[^0-9]/', '', $this->cest),
            ]);
        }

        if ($this->has('cfop')) {
            $this->merge([
                'cfop' => preg_replace('/[^0-9]/', '', $this->cfop),
            ]);
        }

        if ($this->has('codigo_barras')) {
            $this->merge([
                'codigo_barras' => preg_replace('/\s+/', '', $this->codigo_barras),
            ]);
        }
    }
}

