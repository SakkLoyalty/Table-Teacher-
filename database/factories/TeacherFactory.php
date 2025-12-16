<?php

namespace Database\Factories;

use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Teacher::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $degrees = [
            'Bachelor of Education',
            'Master of Education',
            'Bachelor of Science',
            'Master of Science',
            'Bachelor of Arts',
            'Master of Arts',
            'PhD in Education',
            'PhD in Mathematics',
            'PhD in Physics',
            'PhD in Chemistry',
            'Bachelor of Computer Science',
            'Master of Computer Science',
        ];

        return [
            'full_name' => $this->faker->name(),
            'gender' => $this->faker->randomElement(['Male', 'Female', 'Other']),
            'degree' => $this->faker->randomElement($degrees),
            'tel' => $this->faker->phoneNumber(),
        ];
    }
}