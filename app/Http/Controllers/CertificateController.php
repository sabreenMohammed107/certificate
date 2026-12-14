<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\RendersReportPdf;
use App\Models\Certificate;
use App\Models\Course;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CertificateController extends Controller
{
    use RendersReportPdf;

    /**
     * Show the verification search form, or redirect to the certificate whose code was submitted.
     */
    public function search(Request $request): View|RedirectResponse
    {
        $code = Str::upper(preg_replace('/\s+/u', '', mb_scrub($request->string('code')->toString())));

        if ($code === '') {
            return view('frontend.certificates.search');
        }

        $certificate = Str::length($code) <= 32
            ? $this->findByCode($code)
            : null;

        if ($certificate) {
            return redirect()->route('certificates.show', $certificate->code);
        }

        return view('frontend.certificates.search', [
            'code' => $code,
            'status' => 'notfound',
        ]);
    }

    /**
     * Find a certificate by its exact code, or by the same code typed without its dashes.
     */
    private function findByCode(string $code): ?Certificate
    {
        $certificate = Certificate::query()->where('code', $code)->first();
        $codeWithoutDashes = str_replace('-', '', $code);

        if ($certificate || $codeWithoutDashes === '') {
            return $certificate;
        }

        $matches = Certificate::query()
            ->whereRaw("REPLACE(code, '-', '') = ?", [$codeWithoutDashes])
            ->limit(2)
            ->get();

        return $matches->count() === 1 ? $matches->first() : null;
    }

    /**
     * Display the public certificate page.
     */
    public function show(Certificate $certificate): View
    {
        $certificate->load(['student', 'course', 'report']);

        $nextCourses = Course::query()
            ->offered()
            ->whereKeyNot($certificate->course_id)
            ->get();

        return view('frontend.certificates.show', [
            'certificate' => $certificate,
            'student' => $certificate->student,
            'report' => $certificate->report,
            'nextCourses' => $nextCourses,
        ]);
    }

    /**
     * Download the signed certificate PDF.
     */
    public function downloadCertificate(Certificate $certificate): StreamedResponse
    {
        return $this->downloadPrivateFile($certificate, $certificate->certificate_path, 'certificate.pdf');
    }

    /**
     * Generate and download the printable performance report PDF.
     */
    public function downloadReport(Certificate $certificate): Response
    {
        abort_if($certificate->isRevoked(), 404);

        return $this->reportPdf($certificate)->download("{$certificate->code}-report.pdf");
    }

    /**
     * Open the mid exam, final exam or interview report in the browser.
     */
    public function showReportDocument(Certificate $certificate, string $document): Response|StreamedResponse
    {
        abort_if($certificate->isRevoked(), 404);

        return $this->reportDocument($certificate, $document);
    }

    /**
     * Download the certificate holder's CV.
     */
    public function downloadCv(Certificate $certificate): StreamedResponse
    {
        return $this->downloadPrivateFile($certificate, $certificate->student->cv_path, 'cv.pdf');
    }

    private function downloadPrivateFile(Certificate $certificate, ?string $path, string $suffix): StreamedResponse
    {
        abort_if($certificate->isRevoked() || ! $path || ! Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path, "{$certificate->code}-{$suffix}");
    }
}
