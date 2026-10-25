<?php

namespace Database\Factories;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Certificate>
 */
class CertificateFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'CERT-'.fake()->unique()->numerify('#####'),
            'student_id' => Student::factory(),
            'course_id' => Course::factory(),
            'cycle_number' => fake()->numberBetween(1, 30),
            'issued_on' => fake()->dateTimeBetween('-2 years'),
        ];
    }

    /**
     * Indicate that the certificate has been revoked.
     */
    public function revoked(): static
    {
        return $this->state(fn (array $attributes) => [
            'revoked_at' => now(),
        ]);
    }
}
