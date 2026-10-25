<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as PdfDocument;
use Illuminate\Support\Facades\Storage;

trait RendersReportPdf
{
    /**
     * Build the printable A4 performance report for a certificate.
     */
    protected function reportPdf(Certificate $certificate): PdfDocument
    {
        $certificate->loadMissing(['student', 'course', 'report']);

        $avatarPath = $certificate->student->avatar_path;

        return Pdf::loadView('pdf.certificate-report', [
            'certificate' => $certificate,
            'student' => $certificate->student,
            'report' => $certificate->report,
            'logoPath' => public_path('assets/images/logo-print.png'),
            'avatarPath' => $avatarPath && Storage::disk('public')->exists($avatarPath)
                ? Storage::disk('public')->path($avatarPath)
                : null,
        ])->setPaper('a4');
    }
}
