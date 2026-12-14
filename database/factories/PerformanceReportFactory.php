<?php

namespace Database\Factories;

use App\Enums\InterviewGrade;
use App\Models\Certificate;
use App\Models\PerformanceReport;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PerformanceReport>
 */
class PerformanceReportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'certificate_id' => Certificate::factory(),
            'attendance' => fake()->numberBetween(70, 100),
            'lab_assignments' => fake()->numberBetween(60, 100),
            'case_study_assignments' => fake()->numberBetween(60, 100),
            'mid_exam' => fake()->numberBetween(60, 100),
            'final_exam' => fake()->numberBetween(60, 100),
            'interview_grade' => fake()->randomElement(InterviewGrade::cases()),
            'interview_score' => fake()->numberBetween(50, 100),
            'interview_note' => fake()->sentence(14),
            'interviewer_name' => fake()->name(),
            'interviewer_title' => fake()->jobTitle(),
        ];
    }
}
