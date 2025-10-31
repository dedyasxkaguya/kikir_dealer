<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "uuid"=>fake()->uuid(),
            "brand"=>fake()->name(),
            "model"=>fake()->name(),
            "year"=>fake()->numberBetween(2000,2025),
            "price"=>(fake()->numberBetween(20,300))*1000000,
            "isNew"=>false
        ];
    }
    public function isNew():static {
        return $this->state(fn (array $attributes) => [
            'isNew' => true,
        ]);
    }
}
