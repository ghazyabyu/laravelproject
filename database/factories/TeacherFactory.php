<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
             
         'name_id' => $this->faker->unique()->randomElement([ 'pak aji', 'pak fahmi','pak doni', 'pak dwi', 'pak agus']),
         'subject_id' => $this->faker->unique()->randomElement([ 'mobile dev', 'web dev', 'game dev', 'informatika', 'iot']),
            'phone'   => $this->faker->unique()->phoneNumber(),
            'address' => $this->faker->address()
        ];
    }
}
