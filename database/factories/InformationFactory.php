<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Information>
 */
class InformationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "full_name"=>fake()->name(),
            "date_of_birth"=>fake()->date(),
            "job"=>fake()->jobTitle(),
            "wage"=>(fake()->numberBetween(10,100)*1000),
            "id_number"=>fake()->randomNumber(8,true),
            // "credit_card"=>fake()->creditCardDetails()
            "credit_card_name"=>fake()->creditCardType(),
            "credit_card_number"=>fake()->creditCardNumber(),
        ];
    }
}
