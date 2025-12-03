<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoriaRequest extends FormRequest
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
        $categoriaId = $this->route('categoria')->id ?? null;

        return [
            'nome' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('categorias', 'slug')
                    ->where(function ($query) {
                        return $query->where('tenant_id', auth()->user()->tenant_id);
                    })
                    ->ignore($categoriaId),
            ],
            'parent_id' => [
                'nullable',
                Rule::exists('categorias', 'id')->where(function ($query) {
                    return $query->where('tenant_id', auth()->user()->tenant_id);
                }),
                function ($attribute, $value, $fail) use ($categoriaId) {
                    // Evitar que categoria seja pai de si mesma
                    if ($value && (int) $value === (int) $categoriaId) {
                        $fail('Uma categoria não pode ser pai de si mesma.');
                    }
                },
            ],
            'ordem' => ['nullable', 'integer', 'min:0'],
            'descricao' => ['nullable', 'string'],
            'ativo' => ['nullable', 'boolean'],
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
            'nome.max' => 'O nome não pode ter mais de 255 caracteres.',
            'slug.unique' => 'Este slug já está em uso.',
            'slug.regex' => 'O slug deve conter apenas letras minúsculas, números e hífens.',
            'parent_id.exists' => 'A categoria pai selecionada não existe.',
            'ordem.integer' => 'A ordem deve ser um número inteiro.',
            'ordem.min' => 'A ordem não pode ser negativa.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Converter parent_id vazio para null
        if ($this->has('parent_id') && $this->parent_id === '') {
            $this->merge([
                'parent_id' => null,
            ]);
        }
    }
}



