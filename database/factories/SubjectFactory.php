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
        return [
            'teacher_id' => Teacher::factory(),
            'subject_name' => $this->faker->randomElement(['Mobile Development', 'Web Development','Game Development',  'Informatika',
                'Internet of Things' ]),
                       
            'deskripsi' => $this->faker->sentence(8),
        ];
                
           
               
       
    }
}
