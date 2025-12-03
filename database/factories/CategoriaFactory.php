<?php

namespace Database\Factories;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Categoria>
 */
class CategoriaFactory extends Factory
{
    protected $model = Categoria::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nome = fake()->words(2, true);
        
        return [
            'nome' => $nome,
            'slug' => Str::slug($nome),
            'parent_id' => null,
            'ordem' => fake()->numberBetween(1, 100),
            'descricao' => fake()->sentence(),
            'ativo' => true,
        ];
    }

    /**
     * Indicate that the category is inactive.
     */
    public function inativo(): static
    {
        return $this->state(fn (array $attributes) => [
            'ativo' => false,
        ]);
    }

    /**
     * Indicate that the category is a subcategory.
     */
    public function subcategoria(?int $parentId = null): static
    {
        return $this->state(fn (array $attributes) => [
            'parent_id' => $parentId,
        ]);
    }
}
