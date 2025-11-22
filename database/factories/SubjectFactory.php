<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Teacher;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subject>
 */
class SubjectFactory extends Factory
{
    public function definition(): array
    {
      $name = $this->faker->unique()->randomElement(['WEB DEVELOPMENT', 'GAME DEVELOPMENT', 'MOBILE DEVELOPMENT', 'DESKTOP DEVELOPMENT', 'AI ENGINEERING']);

        return [
            'name' => $name,
            'description' => $this->faker->sentence(),
        ];
                
           
               
       
    }
}
