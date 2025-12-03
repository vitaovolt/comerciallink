<?php

namespace Database\Factories;

use App\Models\ProdutoVariacao;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProdutoVariacao>
 */
class ProdutoVariacaoFactory extends Factory
{
    protected $model = ProdutoVariacao::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => null, // Deve ser definido ao criar
            'produto_id' => null, // Deve ser definido ao criar
            'nome' => fake()->randomElement(['Pequeno', 'Médio', 'Grande', 'P', 'M', 'G', 'Vermelho', 'Azul', 'Verde', 'Branco', 'Preto']),
            'codigo' => fake()->optional()->numerify('VAR-####'),
            'codigo_barras' => fake()->optional()->ean13(),
            'preco_adicional' => fake()->randomFloat(2, 0, 50),
            'estoque_atual' => fake()->randomFloat(3, 0, 100),
            'ativo' => true,
            'ordem' => fake()->numberBetween(1, 10),
        ];
    }

    /**
     * Indicate that the variation is inactive.
     */
    public function inativo(): static
    {
        return $this->state(fn (array $attributes) => [
            'ativo' => false,
        ]);
    }
}
