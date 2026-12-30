<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductSpecification;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ProductSpecification> */
class ProductSpecificationFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'brand' => $this->faker->randomElement(['Northfield', 'Brightline', 'Summit', 'Oakwood', 'Prime']),
            'weight_grams' => $this->faker->numberBetween(1, 100) * 50,
            'warranty_months' => $this->faker->randomElement([null, 6, 12, 24]),
        ];
    }
}
