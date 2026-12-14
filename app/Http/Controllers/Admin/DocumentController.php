<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\RendersReportPdf;
use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Student;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    use RendersReportPdf;

    /**
     * Open a certificate's uploaded PDF in the browser.
     *
     * Unlike the public download routes, this also works for revoked certificates.
     */
    public function certificate(Certificate $certificate): StreamedResponse
    {
        return $this->inline($certificate->certificate_path, "{$certificate->code}-certificate.pdf");
    }

    /**
     * Preview the generated performance report in the browser (also for revoked certificates).
     */
    public function report(Certificate $certificate): Response
    {
        return $this->reportPdf($certificate)->stream("{$certificate->code}-report.pdf");
    }

    /**
     * Open the mid exam, final exam or interview report in the browser (also for revoked certificates).
     */
    public function reportFile(Certificate $certificate, string $document): Response|StreamedResponse
    {
        return $this->reportDocument($certificate, $document);
    }

    /**
     * Open a student's private CV in the browser.
     */
    public function cv(Student $student): StreamedResponse
    {
        return $this->inline($student->cv_path, 'cv-'.$student->getKey().'.pdf');
    }

    private function inline(?string $path, string $filename): StreamedResponse
    {
        abort_if(! $path || ! Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->response($path, $filename);
    }
}
