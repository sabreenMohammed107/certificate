<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ReplacesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CertificateRequest;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CertificateController extends Controller
{
    use ReplacesUploads;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $certificates = Certificate::query()
            ->with(['student', 'course'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('code', 'like', "%{$search}%")
                    ->orWhereRelation('student', 'full_name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.certificates.index', [
            'certificates' => $certificates,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.certificates.create', [
            ...$this->formOptions(),
            'certificate' => new Certificate(['issued_on' => now()]),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CertificateRequest $request): RedirectResponse
    {
        $certificate = DB::transaction(fn (): Certificate => $this->save($request, new Certificate));

        return redirect()
            ->route('admin.certificates.edit', $certificate)
            ->with('status', "Certificate {$certificate->code} created.");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Certificate $certificate): View
    {
        $certificate->load('report');

        return view('admin.certificates.edit', [
            ...$this->formOptions(),
            'certificate' => $certificate,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CertificateRequest $request, Certificate $certificate): RedirectResponse
    {
        DB::transaction(fn (): Certificate => $this->save($request, $certificate));

        return redirect()
            ->route('admin.certificates.edit', $certificate)
            ->with('status', "Certificate {$certificate->code} updated.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Certificate $certificate): RedirectResponse
    {
        $certificate->delete();

        return redirect()
            ->route('admin.certificates.index')
            ->with('status', "Certificate {$certificate->code} deleted.");
    }

    /**
     * Persist the certificate, its private PDFs and its performance report.
     */
    private function save(CertificateRequest $request, Certificate $certificate): Certificate
    {
        $certificate->fill($request->safe()->only(['code', 'student_id', 'course_id', 'cycle_number', 'issued_on']));

        if (! $request->boolean('is_revoked')) {
            $certificate->revoked_at = null;
        } elseif (! $certificate->isRevoked()) {
            $certificate->revoked_at = now();
        }

        $certificate->certificate_path = $this->replaceUpload($request, 'certificate_file', $certificate->certificate_path, 'certificates', 'local');
        $certificate->save();

        $report = $certificate->report()->firstOrNew();
        $report->fill($request->validated('report', []));
        $report->interview_poster_path = $this->replaceUpload($request, 'interview_poster', $report->interview_poster_path, 'interview-posters', 'public');
        $report->save();

        return $certificate;
    }

    /**
     * Select options shared by the create and edit forms.
     *
     * @return array{students: Collection<int, string>, courses: Collection<int, string>}
     */
    private function formOptions(): array
    {
        return [
            'students' => Student::query()->orderBy('full_name')->pluck('full_name', 'id'),
            'courses' => Course::query()->orderBy('title')->pluck('title', 'id'),
        ];
    }
}
