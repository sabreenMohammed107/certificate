<?php

namespace Tests\Feature;

use App\Enums\Gender;
use App\Enums\InterviewGrade;
use App\Http\Controllers\Concerns\RendersReportPdf;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\PerformanceReport;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class CertificateVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_page_renders(): void
    {
        $this->get(route('certificates.search'))
            ->assertOk()
            ->assertSee('Verify your certificate')
            ->assertSee('Official registry')
            ->assertSee('Tamper-proof records');
    }

    public function test_search_redirects_to_the_certificate_ignoring_case_and_whitespace(): void
    {
        $certificate = Certificate::factory()->create(['code' => 'CERT-10224']);

        $this->get(route('certificates.search', ['code' => '  cert-10224 ']))
            ->assertRedirect(route('certificates.show', $certificate->code));
    }

    #[TestWith(['240 - 359 - 167'])]
    #[TestWith(["240-359-\u{00A0}167"])]
    #[TestWith(['240 359 167'])]
    #[TestWith(['240359167'])]
    public function test_search_ignores_spaces_and_missing_dashes_in_the_code(string $typedCode): void
    {
        Certificate::factory()->create(['code' => '240-359-167']);

        $this->get(route('certificates.search', ['code' => $typedCode]))
            ->assertRedirect(route('certificates.show', '240-359-167'));
    }

    public function test_search_without_dashes_does_not_guess_between_matching_codes(): void
    {
        Certificate::factory()->create(['code' => '12-345']);
        Certificate::factory()->create(['code' => '123-45']);

        $this->get(route('certificates.search', ['code' => '12345']))
            ->assertOk()
            ->assertSee('Certificate ID not found');
        $this->get(route('certificates.search', ['code' => '123-45']))
            ->assertRedirect(route('certificates.show', '123-45'));
    }

    public function test_search_reports_unknown_codes(): void
    {
        $this->get(route('certificates.search', ['code' => 'CERT-00000']))
            ->assertOk()
            ->assertSee('Certificate ID not found');
    }

    public function test_search_treats_overlong_codes_as_not_found(): void
    {
        $this->get(route('certificates.search', ['code' => str_repeat('A', 200)]))
            ->assertOk()
            ->assertSee('Certificate ID not found');
    }

    public function test_certificate_page_shows_course_student_and_performance(): void
    {
        $student = Student::factory()->create(['full_name' => 'Mariam Adel Hassan', 'email' => 'mariam@example.com']);
        $course = Course::factory()->create(['title' => 'Full-Stack Web Development']);
        $certificate = Certificate::factory()->for($student)->for($course)->create([
            'code' => 'CERT-10224',
            'cycle_number' => 14,
            'issued_on' => '2026-09-12',
        ]);
        PerformanceReport::factory()->for($certificate)->create([
            'lab_assignments' => 96,
            'interview_grade' => InterviewGrade::VeryGood,
            'interview_note' => 'Clear thinker with strong fundamentals.',
            'interviewer_name' => 'Omar Fathy',
        ]);

        $this->get(route('certificates.show', 'CERT-10224'))
            ->assertOk()
            ->assertSee('✓ Verified')
            ->assertSee('Full-Stack Web Development')
            ->assertSee('12 Sep 2026')
            ->assertSee('Mariam Adel Hassan')
            ->assertSee('MA')
            ->assertSee('mailto:mariam@example.com', false)
            ->assertSee('96%')
            ->assertSee('Very Good')
            ->assertSee('bg-teal-600', false)
            ->assertDontSee('grade-perfect', false)
            ->assertSee('Clear thinker with strong fundamentals.')
            ->assertSee('Omar Fathy');
    }

    /**
     * @return array<string, array{?int, ?int, ?int, ?int, ?string}>
     */
    public static function overallProgressScores(): array
    {
        return [
            'all three' => [75, 94, 75, 81, 'Very Good'],
            'half rounds up' => [93, 92, null, 93, 'Excellent'],
            'no mid exam' => [null, 82, 75, 79, 'Very Good'],
            'single score' => [63, null, null, 63, 'Pass'],
            'zero still counts' => [0, 80, null, 40, 'Failed'],
            'no scores' => [null, null, null, null, null],
            'excellent starts at 85' => [85, null, null, 85, 'Excellent'],
            'below excellent' => [84, null, null, 84, 'Very Good'],
            'very good starts at 75' => [75, null, null, 75, 'Very Good'],
            'below very good' => [74, null, null, 74, 'Good'],
            'good starts at 65' => [65, null, null, 65, 'Good'],
            'pass starts at 50' => [50, null, null, 50, 'Pass'],
        ];
    }

    #[DataProvider('overallProgressScores')]
    public function test_overall_progress_averages_only_the_available_scores(?int $midExam, ?int $finalExam, ?int $interview, ?int $expected, ?string $grade): void
    {
        $certificate = Certificate::factory()->create();
        $report = PerformanceReport::factory()->for($certificate)->create([
            'attendance' => 88,
            'lab_assignments' => null,
            'case_study_assignments' => null,
            'mid_exam' => $midExam,
            'final_exam' => $finalExam,
            'interview_grade' => InterviewGrade::Good,
            'interview_score' => $interview,
        ]);

        $this->assertSame($expected, $report->overall_progress);

        $response = $this->get(route('certificates.show', $certificate->code))->assertOk()->assertDontSee('Attendance');

        $expected === null
            ? $response->assertDontSee('Overall Progress')
            : $response->assertSeeInOrder(['Overall Progress', "{$grade} ({$expected}%)", "width: {$expected}%; background: ".InterviewGrade::fromPercentage($expected)->hexColor()], false);
    }

    public function test_students_without_a_photo_get_the_default_avatar_for_their_gender(): void
    {
        Storage::fake('public');
        $student = Student::factory()->create(['gender' => Gender::Female]);
        $certificate = Certificate::factory()->for($student)->create();
        $url = route('certificates.show', $certificate->code);

        $this->get($url)->assertSee('avatars/female.png', false)->assertDontSee('avatars/male.png', false);

        $student->update(['gender' => Gender::Male]);
        $this->get($url)->assertSee('avatars/male.png', false);

        $student->update(['avatar_path' => 'avatars/photo.jpg']);
        $this->get($url)->assertSee('avatars/photo.jpg', false)->assertDontSee('avatars/male.png', false);

        $student->update(['avatar_path' => null, 'gender' => null]);
        $this->get($url)->assertDontSee('avatars/', false)->assertSee($student->initials);
    }

    public function test_interview_video_is_a_click_to_load_youtube_embed(): void
    {
        $certificate = Certificate::factory()->create();
        PerformanceReport::factory()->for($certificate)->create([
            'interview_video_url' => 'https://youtu.be/dQw4w9WgXcQ?si=share',
        ]);

        $this->get(route('certificates.show', $certificate->code))
            ->assertOk()
            ->assertSee('data-youtube-embed="https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?autoplay=1', false)
            ->assertSee('https://www.youtube.com/watch?v=dQw4w9WgXcQ', false)
            ->assertSee('https://i.ytimg.com/vi/dQw4w9WgXcQ/hqdefault.jpg', false)
            ->assertSee('youtube-embed.js', false)
            ->assertDontSee('<video', false);
    }

    public function test_non_youtube_video_links_are_not_rendered(): void
    {
        $certificate = Certificate::factory()->create();
        PerformanceReport::factory()->for($certificate)->create([
            'interview_note' => 'Solid work.',
            'interview_video_url' => 'https://example.com/interview.mp4',
        ]);

        $this->get(route('certificates.show', $certificate->code))
            ->assertOk()
            ->assertSee('Solid work.')
            ->assertDontSee('data-youtube-embed', false);
    }

    public function test_perfect_grade_gets_the_celebration_halo(): void
    {
        $certificate = Certificate::factory()->create();
        PerformanceReport::factory()->for($certificate)->create(['interview_grade' => InterviewGrade::Perfect]);

        $this->get(route('certificates.show', $certificate->code))
            ->assertOk()
            ->assertSee('Perfect')
            ->assertSee('grade-perfect', false)
            ->assertSee('grade-sparkle', false);
    }

    public function test_next_courses_exclude_the_certificate_course_and_unoffered_courses(): void
    {
        $course = Course::factory()->create(['title' => 'Current Course']);
        Course::factory()->create(['title' => 'Offered Course']);
        Course::factory()->notOffered()->create(['title' => 'Retired Course']);
        $certificate = Certificate::factory()->for($course)->create();

        $this->get(route('certificates.show', $certificate->code))
            ->assertOk()
            ->assertSee('Next courses')
            ->assertSee('Offered Course')
            ->assertDontSee('Retired Course');
    }

    public function test_the_courses_page_lists_offered_courses_and_is_linked_from_the_home_page(): void
    {
        Course::factory()->create(['title' => 'Offered Course']);
        Course::factory()->notOffered()->create(['title' => 'Retired Course']);

        $this->get(route('certificates.search'))->assertOk()->assertSee(route('courses.index'), false);

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Our courses')
            ->assertSee('Offered Course')
            ->assertDontSee('Retired Course');
    }

    public function test_the_sitemap_lists_public_pages_only(): void
    {
        $certificate = Certificate::factory()->create(['code' => 'CERT-55555']);

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=utf-8')
            ->assertSee('<loc>'.route('courses.index').'</loc>', false)
            ->assertSee('<loc>'.route('certificates.search').'</loc>', false)
            ->assertDontSee($certificate->code);
    }

    public function test_next_course_cards_show_start_date_and_whatsapp_number(): void
    {
        config(['academy.whatsapp_number' => '201090873748']);
        $certificate = Certificate::factory()->create();
        Course::factory()->create([
            'title' => 'Kubernetes',
            'starts_on' => '2026-11-15',
            'whatsapp_number' => '+20 111 222 3333',
            'sort_order' => 1,
        ]);
        Course::factory()->create(['title' => 'Terraform', 'starts_on' => null, 'whatsapp_number' => null, 'sort_order' => 2]);

        $this->get(route('certificates.show', $certificate->code))
            ->assertOk()
            ->assertSee('15 Nov 2026')
            ->assertSee('https://wa.me/201112223333?text=', false)
            ->assertSee('https://wa.me/201090873748?text=', false)
            ->assertSee('Contact us on WhatsApp about Terraform', false);
    }

    public function test_unknown_certificate_returns_not_found(): void
    {
        $this->get(route('certificates.show', 'CERT-404'))->assertNotFound();
    }

    public function test_certificate_pdf_can_be_downloaded(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('certificates/sample.pdf', '%PDF-1.4 sample');
        $certificate = Certificate::factory()->create([
            'code' => 'CERT-20001',
            'certificate_path' => 'certificates/sample.pdf',
        ]);

        $this->get(route('certificates.pdf', $certificate->code))
            ->assertOk()
            ->assertDownload('CERT-20001-certificate.pdf');
    }

    public function test_missing_files_return_not_found(): void
    {
        $certificate = Certificate::factory()->create();

        $this->get(route('certificates.pdf', $certificate->code))->assertNotFound();
        $this->get(route('certificates.cv', $certificate->code))->assertNotFound();
    }

    public function test_report_pdf_is_generated_from_the_certificate_data(): void
    {
        $student = Student::factory()->create(['full_name' => 'Mariam Adel Hassan']);
        $certificate = Certificate::factory()->for($student)->create(['code' => 'CERT-50001']);
        PerformanceReport::factory()->for($certificate)->create(['interview_grade' => InterviewGrade::Perfect]);

        $response = $this->get(route('certificates.report.pdf', $certificate->code))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertDownload('CERT-50001-report.pdf');

        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_report_pdf_renders_without_a_performance_report(): void
    {
        $certificate = Certificate::factory()->create();

        $this->get(route('certificates.report.pdf', $certificate->code))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_report_view_contains_the_student_and_scores(): void
    {
        $student = Student::factory()->create(['full_name' => 'Mariam Adel Hassan', 'email' => 'mariam@example.com']);
        $certificate = Certificate::factory()->for($student)->create(['code' => 'CERT-50002']);
        PerformanceReport::factory()->for($certificate)->create([
            'lab_assignments' => 96,
            'final_exam' => 91,
            'interview_grade' => InterviewGrade::Excellent,
            'interview_note' => 'Clear thinker.',
        ]);
        $certificate->load(['student', 'course', 'report']);

        $this->view('pdf.certificate-report', [
            'certificate' => $certificate,
            'student' => $student,
            'report' => $certificate->report,
            'logoPath' => public_path('assets/images/logo.png'),
            'avatarPath' => null,
        ])
            ->assertSee('Mariam Adel Hassan')
            ->assertSee('mariam@example.com')
            ->assertSee('CERT-50002')
            ->assertSee('96%')
            ->assertSee('91%')
            ->assertSee('Excellent')
            ->assertSee('#059669', false)
            ->assertSee('Clear thinker.')
            ->assertSee(route('certificates.show', 'CERT-50002'));
    }

    public function test_scores_link_to_their_reports_and_the_interview_shows_its_percentage(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('reports/mid.pdf', '%PDF-1.4 mid');
        $certificate = Certificate::factory()->create(['code' => 'CERT-60001']);
        PerformanceReport::factory()->for($certificate)->create([
            'mid_exam_report_path' => 'reports/mid.pdf',
            'interview_grade' => InterviewGrade::Excellent,
            'interview_score' => 88,
            'interview_note' => null,
            'interviewer_name' => 'Omar Fathy',
        ]);
        $midUrl = route('certificates.reports.show', ['CERT-60001', 'mid-exam']);
        $finalUrl = route('certificates.reports.show', ['CERT-60001', 'final-exam']);
        $interviewUrl = route('certificates.reports.show', ['CERT-60001', 'interview']);

        $this->get(route('certificates.show', 'CERT-60001'))
            ->assertOk()
            ->assertSee($midUrl, false)
            ->assertDontSee($finalUrl, false)
            ->assertSee($interviewUrl, false)
            ->assertSee('(88%)')
            ->assertSee('Omar Fathy');

        $response = $this->get($midUrl)->assertOk();
        $this->assertStringStartsWith('inline', $response->headers->get('Content-Disposition'));
        $this->get($finalUrl)->assertNotFound();
        $this->assertStringStartsWith('%PDF-', $this->get($interviewUrl)->assertOk()->getContent());
    }

    public function test_an_uploaded_interview_report_replaces_the_generated_one(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('reports/interview.pdf', '%PDF-1.4 uploaded');
        $certificate = Certificate::factory()->create();
        PerformanceReport::factory()->for($certificate)->create(['interview_report_path' => 'reports/interview.pdf']);

        $response = $this->get(route('certificates.reports.show', [$certificate->code, 'interview']))->assertOk();

        $this->assertSame('%PDF-1.4 uploaded', $response->streamedContent());
    }

    public function test_exam_report_view_uses_the_certificate_data_and_escapes_the_exam_text(): void
    {
        $certificate = Certificate::factory()
            ->for(Student::factory()->create(['full_name' => 'Mariam Adel Hassan']))
            ->create();
        $renderer = new class
        {
            use RendersReportPdf;

            public function html(Certificate $certificate, string $text): string
            {
                return $this->examReportPdf($certificate, 'Mid Exam Report', $text)->getDomPDF()->outputHtml();
            }
        };

        $html = $renderer->html($certificate, <<<'TXT'
        ========================================================================
          DevOps Mid-Course Exam - Student Report
        ========================================================================
        Student name : Someone Else
        Mobile       : 01000000000
        Exam date    : 2026-04-25

        ------------------------------------------------------------------------
          RESULT SUMMARY
        ------------------------------------------------------------------------
        TOTAL               : 86/96
        PERCENTAGE          : 89.6%

        ------------------------------------------------------------------------
          WRONG MCQ ANSWERS AND CORRECTIONS (1)
        ------------------------------------------------------------------------
        Q2. Which is true about <containers>?
           Your answer   : B) Own kernel
           Correct answer: A) Shared kernel
        ========================================================================
        TXT);

        $this->assertStringContainsString('Mariam Adel Hassan', $html);
        $this->assertStringContainsString('PERCENTAGE : 89.6%', $html);
        $this->assertStringContainsString('Wrong MCQ answers and corrections (1)', $html);
        $this->assertStringContainsString('&lt;containers&gt;', $html);
        $this->assertStringNotContainsString('Someone Else', $html);
        $this->assertStringNotContainsString('01000000000', $html);
        $this->assertStringNotContainsString('=====', $html);
    }

    public function test_revoked_certificates_have_no_public_report(): void
    {
        $certificate = Certificate::factory()->revoked()->create();
        PerformanceReport::factory()->for($certificate)->create();

        $this->get(route('certificates.report.pdf', $certificate->code))->assertNotFound();
        $this->get(route('certificates.reports.show', [$certificate->code, 'interview']))->assertNotFound();
    }

    public function test_revoked_certificates_are_flagged_and_cannot_be_downloaded(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('certificates/sample.pdf', '%PDF-1.4 sample');
        $certificate = Certificate::factory()->revoked()->create(['certificate_path' => 'certificates/sample.pdf']);

        $this->get(route('certificates.show', $certificate->code))
            ->assertOk()
            ->assertSee('Revoked on')
            ->assertDontSee('Download Verified Certificate');

        $this->get(route('certificates.pdf', $certificate->code))->assertNotFound();
    }
}
