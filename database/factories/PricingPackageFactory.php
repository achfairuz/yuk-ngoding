<?php

namespace Database\Factories;

use App\Models\PricingPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PricingPackage>
 */
class PricingPackageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category' => fake()->randomElement(PricingPackage::CATEGORIES),
            'name' => 'Paket '.fake()->unique()->word(),
            'price' => fake()->numberBetween(1, 50) * 100000,
            'price_note' => null,
            'features' => implode("\n", fake()->words(3)),
            'is_popular' => false,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function popular(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_popular' => true,
        ]);
    }
}
