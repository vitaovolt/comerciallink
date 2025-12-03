<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Produto>
 */
class ProdutoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => null, // Deve ser definido ao criar
            'categoria_id' => null, // Deve ser definido ao criar
            'nome' => fake()->words(3, true),
            'descricao' => fake()->optional()->sentence(),
            'codigo' => fake()->unique()->numerify('PROD-####'),
            'codigo_barras' => fake()->optional()->ean13(),
            'unidade_medida' => fake()->randomElement(['UN', 'KG', 'LT', 'MT', 'CX']),
            'marca' => fake()->optional()->company(),
            'modelo' => fake()->optional()->word(),
            'preco_custo' => fake()->randomFloat(2, 10, 100),
            'preco_venda' => fake()->randomFloat(2, 20, 200),
            'preco_promocional' => null,
            'promocao_inicio' => null,
            'promocao_fim' => null,
            'estoque_atual' => fake()->randomFloat(3, 0, 100),
            'estoque_minimo' => fake()->randomFloat(3, 5, 20),
            'estoque_maximo' => fake()->randomFloat(3, 100, 500),
            'controla_estoque' => true,
            'ncm' => fake()->optional()->numerify('####.##.##'),
            'cest' => null,
            'cfop' => fake()->optional()->numerify('####'),
            'origem' => fake()->numberBetween(0, 8),
            'cst_icms' => fake()->optional()->numerify('###'),
            'aliquota_icms' => fake()->randomFloat(2, 0, 18),
            'cst_ipi' => null,
            'aliquota_ipi' => null,
            'cst_pis' => null,
            'aliquota_pis' => null,
            'cst_cofins' => null,
            'aliquota_cofins' => null,
            'tipo_produto' => fake()->randomElement(['produto', 'servico']),
            'tributado' => true,
            'ativo' => true,
            'destaque' => false,
            'peso_gramas' => fake()->optional()->numberBetween(100, 5000),
            'largura_cm' => fake()->optional()->numberBetween(10, 100),
            'altura_cm' => fake()->optional()->numberBetween(10, 100),
            'comprimento_cm' => fake()->optional()->numberBetween(10, 100),
            'observacoes' => fake()->optional()->sentence(),
        ];
    }
}
