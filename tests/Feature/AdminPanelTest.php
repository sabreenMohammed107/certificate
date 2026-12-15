<?php

namespace Tests\Feature;

use App\Enums\Gender;
use App\Enums\InterviewGrade;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\PerformanceReport;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_admin_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_users_are_forbidden(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_admins_can_log_in_and_out(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post(route('admin.login.store'), ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_non_admin_users_cannot_log_in(): void
    {
        $user = User::factory()->create();

        $this->post(route('admin.login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * @return array<string, array{string}>
     */
    public static function adminPages(): array
    {
        return [
            'dashboard' => ['admin.dashboard'],
            'certificates index' => ['admin.certificates.index'],
            'certificates create' => ['admin.certificates.create'],
            'certificates edit' => ['admin.certificates.edit'],
            'students index' => ['admin.students.index'],
            'students create' => ['admin.students.create'],
            'students edit' => ['admin.students.edit'],
            'courses index' => ['admin.courses.index'],
            'courses create' => ['admin.courses.create'],
            'courses edit' => ['admin.courses.edit'],
        ];
    }

    #[DataProvider('adminPages')]
    public function test_admin_pages_render(string $routeName): void
    {
        $certificate = Certificate::factory()->create();
        PerformanceReport::factory()->for($certificate)->create();

        $parameter = match (true) {
            str_starts_with($routeName, 'admin.certificates.') => $certificate,
            str_starts_with($routeName, 'admin.students.') => $certificate->student,
            str_starts_with($routeName, 'admin.courses.') => $certificate->course,
            default => null,
        };

        $this->actingAs(User::factory()->admin()->create())
            ->get(route($routeName, $parameter))
            ->assertOk();
    }

    public function test_admin_can_create_a_certificate_with_report_and_documents(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $student = Student::factory()->create();
        $course = Course::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.certificates.store'), [
                'code' => 'cert-30001',
                'student_id' => $student->id,
                'course_id' => $course->id,
                'cycle_number' => 3,
                'issued_on' => '2026-05-01',
                'certificate_file' => UploadedFile::fake()->create('certificate.pdf', 100, 'application/pdf'),
                'interview_poster' => UploadedFile::fake()->image('poster.jpg'),
                'report' => ['attendance' => 90, 'final_exam' => 85, 'interview_grade' => 'very_good'],
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $certificate = Certificate::query()->where('code', 'CERT-30001')->firstOrFail();
        $this->assertNull($certificate->revoked_at);
        $this->assertSame(90, $certificate->report->attendance);
        $this->assertSame(InterviewGrade::VeryGood, $certificate->report->interview_grade);
        Storage::disk('local')->assertExists($certificate->certificate_path);
        Storage::disk('public')->assertExists($certificate->report->interview_poster_path);
    }

    public function test_uploaded_text_exam_reports_are_converted_to_pdf_and_pdfs_are_kept(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('reports/old.pdf', '%PDF-1.4 old');
        $certificate = Certificate::factory()->create();
        PerformanceReport::factory()->for($certificate)->create(['mid_exam_report_path' => 'reports/old.pdf']);

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.certificates.update', $certificate), [
                ...$certificate->only(['code', 'student_id', 'course_id', 'cycle_number']),
                'issued_on' => '2026-05-01',
                'mid_exam_report_file' => UploadedFile::fake()->createWithContent('mid.txt', "PERCENTAGE : 89.6%\n"),
                'final_exam_report_file' => UploadedFile::fake()->createWithContent('final.pdf', '%PDF-1.4 final'),
                'report' => ['interview_score' => 88],
            ])
            ->assertSessionHasNoErrors();

        $report = $certificate->report()->firstOrFail();
        $this->assertSame(88, $report->interview_score);
        $this->assertStringStartsWith('%PDF-', Storage::disk('local')->get($report->mid_exam_report_path));
        $this->assertSame('%PDF-1.4 final', Storage::disk('local')->get($report->final_exam_report_path));
        $this->assertNull($report->interview_report_path);
        Storage::disk('local')->assertMissing('reports/old.pdf');
    }

    public function test_report_uploads_and_interview_score_are_validated(): void
    {
        $certificate = Certificate::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.certificates.update', $certificate), [
                'mid_exam_report_file' => UploadedFile::fake()->image('mid.png'),
                'interview_report_file' => UploadedFile::fake()->createWithContent('interview.txt', 'notes'),
                'report' => ['interview_score' => 101],
            ])
            ->assertSessionHasErrors(['mid_exam_report_file', 'interview_report_file', 'report.interview_score']);
    }

    public function test_report_files_open_for_admins_only_even_when_revoked(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('reports/mid.pdf', '%PDF-1.4 mid');
        $certificate = Certificate::factory()->revoked()->create();
        PerformanceReport::factory()->for($certificate)->create(['mid_exam_report_path' => 'reports/mid.pdf']);
        $url = route('admin.certificates.reports.show', [$certificate, 'mid-exam']);

        $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get($url)->assertOk();
    }

    public function test_interview_grade_must_be_one_of_the_allowed_words(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.certificates.store'), [
                'code' => 'CERT-30003',
                'student_id' => Student::factory()->create()->id,
                'course_id' => Course::factory()->create()->id,
                'cycle_number' => 1,
                'issued_on' => '2026-05-01',
                'report' => ['interview_grade' => 'A'],
            ])
            ->assertSessionHasErrors('report.interview_grade');
    }

    public function test_interview_video_must_be_a_youtube_link(): void
    {
        $admin = User::factory()->admin()->create();
        $payload = fn (string $videoUrl): array => [
            'code' => 'CERT-30004',
            'student_id' => Student::factory()->create()->id,
            'course_id' => Course::factory()->create()->id,
            'cycle_number' => 1,
            'issued_on' => '2026-05-01',
            'report' => ['interview_video_url' => $videoUrl],
        ];

        $this->actingAs($admin)
            ->post(route('admin.certificates.store'), $payload('https://vimeo.com/76979871'))
            ->assertSessionHasErrors(['report.interview_video_url' => 'The YouTube link must be a YouTube video link (e.g. https://www.youtube.com/watch?v=…).']);

        $this->actingAs($admin)
            ->post(route('admin.certificates.store'), $payload('https://youtu.be/dQw4w9WgXcQ'))
            ->assertSessionHasNoErrors();

        $this->assertSame('dQw4w9WgXcQ', Certificate::query()->where('code', 'CERT-30004')->firstOrFail()->report->youtube_id);
    }

    public function test_edit_page_links_to_uploaded_documents_which_open_inline(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('certificates/a.pdf', '%PDF-1.4 certificate');
        $certificate = Certificate::factory()->revoked()->create([
            'code' => 'CERT-40001',
            'certificate_path' => 'certificates/a.pdf',
        ]);
        $admin = User::factory()->admin()->create();
        $certificateUrl = route('admin.certificates.pdf', $certificate);

        $this->actingAs($admin)
            ->get(route('admin.certificates.edit', $certificate))
            ->assertOk()
            ->assertSee($certificateUrl, false)
            ->assertSee(route('admin.certificates.report', $certificate), false)
            ->assertSee('View current file')
            ->assertSee('Preview report')
            ->assertDontSee('name="report_file"', false);

        $response = $this->actingAs($admin)->get($certificateUrl)->assertOk();
        $this->assertStringStartsWith('inline', $response->headers->get('Content-Disposition'));
        $this->assertSame('%PDF-1.4 certificate', $response->streamedContent());
    }

    public function test_admin_can_set_a_student_gender(): void
    {
        $admin = User::factory()->admin()->create();
        $student = Student::factory()->create(['gender' => null]);

        $this->actingAs($admin)
            ->put(route('admin.students.update', $student), ['full_name' => $student->full_name, 'gender' => 'other'])
            ->assertSessionHasErrors('gender');

        $this->actingAs($admin)
            ->put(route('admin.students.update', $student), ['full_name' => $student->full_name, 'gender' => 'female'])
            ->assertSessionHasNoErrors();

        $this->assertSame(Gender::Female, $student->fresh()->gender);
    }

    public function test_student_cv_can_be_viewed_from_the_edit_page(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('cvs/a.pdf', '%PDF-1.4 cv');
        $student = Student::factory()->create(['cv_path' => 'cvs/a.pdf']);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.students.edit', $student))
            ->assertSee(route('admin.students.cv', $student), false);

        $this->actingAs($admin)->get(route('admin.students.cv', $student))->assertOk();
    }

    public function test_documents_are_not_viewable_by_non_admins_or_when_missing(): void
    {
        $certificate = Certificate::factory()->create();
        $url = route('admin.certificates.pdf', $certificate);

        $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
        $this->actingAs(User::factory()->create())->get(route('admin.certificates.report', $certificate))->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get($url)->assertNotFound();
    }

    public function test_admin_can_preview_the_generated_report_even_when_revoked(): void
    {
        $certificate = Certificate::factory()->revoked()->create(['code' => 'CERT-40002']);
        PerformanceReport::factory()->for($certificate)->create();

        $response = $this->actingAs(User::factory()->admin()->create())
            ->get(route('admin.certificates.report', $certificate))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->assertStringStartsWith('inline', $response->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF-', $response->getContent());
    }

    public function test_certificate_codes_must_be_unique(): void
    {
        Certificate::factory()->create(['code' => 'CERT-30002']);

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.certificates.store'), [
                'code' => 'cert-30002',
                'student_id' => Student::factory()->create()->id,
                'course_id' => Course::factory()->create()->id,
                'cycle_number' => 1,
                'issued_on' => '2026-05-01',
            ])
            ->assertSessionHasErrors('code');
    }

    public function test_uploads_are_limited_to_20_megabytes(): void
    {
        Storage::fake('local');
        $admin = User::factory()->admin()->create();
        $payload = fn (int $kilobytes): array => [
            'full_name' => 'Upload Test',
            'cv' => UploadedFile::fake()->create('cv.pdf', $kilobytes, 'application/pdf'),
        ];

        $this->actingAs($admin)
            ->post(route('admin.students.store'), $payload(20480))
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->post(route('admin.students.store'), $payload(20481))
            ->assertSessionHasErrors('cv');
    }

    public function test_admin_can_revoke_a_certificate(): void
    {
        $certificate = Certificate::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->put(route('admin.certificates.update', $certificate), [
                'code' => $certificate->code,
                'student_id' => $certificate->student_id,
                'course_id' => $certificate->course_id,
                'cycle_number' => $certificate->cycle_number,
                'issued_on' => $certificate->issued_on->format('Y-m-d'),
                'is_revoked' => '1',
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue($certificate->fresh()->isRevoked());
    }

    public function test_admin_can_create_a_course_with_a_generated_slug(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.courses.store'), ['title' => 'Kubernetes in Production', 'is_offered' => '1'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.courses.index'));

        $this->assertDatabaseHas('courses', ['slug' => 'kubernetes-in-production', 'is_offered' => true]);
    }

    public function test_admin_can_set_a_course_start_date_and_whatsapp_number(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.courses.store'), ['title' => 'Docker Deep Dive', 'whatsapp_number' => 'not a number'])
            ->assertSessionHasErrors('whatsapp_number');

        $this->actingAs($admin)
            ->post(route('admin.courses.store'), [
                'title' => 'Docker Deep Dive',
                'starts_on' => '2026-12-01',
                'whatsapp_number' => '+20 109 087 3748',
                'is_offered' => '1',
            ])
            ->assertSessionHasNoErrors();

        $course = Course::query()->where('slug', 'docker-deep-dive')->firstOrFail();
        $this->assertSame('2026-12-01', $course->starts_on->toDateString());
        $this->assertStringStartsWith('https://wa.me/201090873748?text=', $course->enquiryUrl());
    }

    public function test_courses_with_certificates_cannot_be_deleted(): void
    {
        $certificate = Certificate::factory()->create();

        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('admin.courses.destroy', $certificate->course))
            ->assertSessionHas('error');

        $this->assertModelExists($certificate->course);
    }

    public function test_deleting_a_student_removes_their_certificates_and_files(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('certificates/a.pdf', 'pdf');
        Storage::disk('local')->put('cvs/a.pdf', 'pdf');
        Storage::disk('local')->put('reports/a.pdf', 'pdf');
        $student = Student::factory()->create(['cv_path' => 'cvs/a.pdf']);
        $certificate = Certificate::factory()->for($student)->create(['certificate_path' => 'certificates/a.pdf']);
        PerformanceReport::factory()->for($certificate)->create(['final_exam_report_path' => 'reports/a.pdf']);

        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('admin.students.destroy', $student))
            ->assertRedirect(route('admin.students.index'));

        $this->assertModelMissing($student);
        $this->assertModelMissing($certificate);
        $this->assertDatabaseCount('performance_reports', 0);
        Storage::disk('local')->assertMissing(['certificates/a.pdf', 'cvs/a.pdf', 'reports/a.pdf']);
    }
}
