<?php

namespace Database\Factories;

use App\Enums\Gender;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->name();
        $handle = Str::slug($name);

        return [
            'full_name' => $name,
            'gender' => fake()->randomElement(Gender::cases()),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->e164PhoneNumber(),
            'linkedin_url' => "https://linkedin.com/in/{$handle}",
            'github_url' => "https://github.com/{$handle}",
        ];
    }
}
