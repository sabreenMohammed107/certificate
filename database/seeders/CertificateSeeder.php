<?php

namespace Database\Seeders;

use App\Enums\InterviewGrade;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\PerformanceReport;
use App\Models\Student;
use Illuminate\Database\Seeder;

class CertificateSeeder extends Seeder
{
    /**
     * Seed the template's sample certificate (CERT-10224) and one certificate per random student.
     */
    public function run(): void
    {
        $sample = Certificate::query()->updateOrCreate(['code' => 'CERT-10224'], [
            'student_id' => Student::query()->where('email', 'mariam.adel@example.com')->value('id'),
            'course_id' => Course::query()->where('slug', 'full-stack-web-development')->value('id'),
            'cycle_number' => 14,
            'issued_on' => '2026-09-12',
        ]);

        $sample->report()->updateOrCreate([], [
            'attendance' => 96,
            'lab_assignments' => 92,
            'case_study_assignments' => 88,
            'mid_exam' => 84,
            'final_exam' => 91,
            'interview_grade' => InterviewGrade::Perfect,
            'interview_note' => 'Clear thinker with strong fundamentals. Ready for a junior-to-mid developer role.',
            'interviewer_name' => 'Omar Fathy',
            'interviewer_title' => 'Senior Software Engineer',
        ]);

        $courseIds = Course::query()->pluck('id');

        Student::query()
            ->whereDoesntHave('certificates')
            ->get()
            ->each(function (Student $student) use ($courseIds): void {
                $certificate = Certificate::factory()->for($student)->create([
                    'course_id' => $courseIds->random(),
                ]);

                PerformanceReport::factory()->for($certificate)->create();
            });
    }
}
