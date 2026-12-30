<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductSpecification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'created_by' => User::factory(),
            'sku' => $this->faker->unique()->bothify('PRD-#####'),
            'name' => ucfirst($this->faker->words(3, true)),
            'description' => $this->faker->sentence(12),
            'price' => $this->faker->numberBetween(5, 2000) * 1000,
            'stock' => $this->faker->numberBetween(0, 120),
            'is_active' => $this->faker->boolean(85),
        ];
    }

    /** Fill in the relations a test or seeder did not set itself. */
    public function configure(): static
    {
        return $this->afterCreating(function (Product $product): void {
            if ($product->categories()->doesntExist()) {
                $product->categories()->attach(Category::factory()->create());
            }

            if ($product->specification()->doesntExist()) {
                ProductSpecification::factory()->for($product)->create();
            }
        });
    }
}
