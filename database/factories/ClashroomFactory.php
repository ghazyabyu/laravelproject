<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Clashroom>
 */
class ClashroomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
       
         'name' => $this->faker->unique()->randomElement([ '11 RPL 2', '11 RPL 1'])
        ];
    }
}
