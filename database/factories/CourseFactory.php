<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = Str::title(fake()->unique()->words(3, true));

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'starts_on' => fake()->optional()->dateTimeBetween('now', '+6 months'),
            'is_offered' => true,
            'sort_order' => fake()->numberBetween(0, 100),
        ];
    }

    /**
     * Indicate that the course is not currently open for enrollment.
     */
    public function notOffered(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_offered' => false,
        ]);
    }
}
