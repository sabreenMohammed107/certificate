<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as PdfDocument;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

trait RendersReportPdf
{
    /**
     * Build the printable A4 performance report for a certificate.
     */
    protected function reportPdf(Certificate $certificate): PdfDocument
    {
        $certificate->loadMissing(['student', 'course', 'report']);

        $avatarPath = $certificate->student->avatar_path;
        $defaultAvatarPath = $certificate->student->gender?->avatarPath();

        return Pdf::loadView('pdf.certificate-report', [
            'certificate' => $certificate,
            'student' => $certificate->student,
            'report' => $certificate->report,
            'logoPath' => public_path('assets/images/logo-print.png'),
            'avatarPath' => $avatarPath && Storage::disk('public')->exists($avatarPath)
                ? Storage::disk('public')->path($avatarPath)
                : ($defaultAvatarPath ? public_path($defaultAvatarPath) : null),
        ])->setPaper('a4');
    }

    /**
     * Build a branded PDF from the plain-text report exported by the exam system.
     */
    protected function examReportPdf(Certificate $certificate, string $title, string $text): PdfDocument
    {
        $certificate->loadMissing(['student', 'course']);

        return Pdf::loadView('pdf.exam-report', [
            'certificate' => $certificate,
            'title' => $title,
            'sections' => $this->examReportSections($text),
            'logoPath' => public_path('assets/images/logo-print.png'),
        ])->setPaper('a4')->setOption('isFontSubsettingEnabled', true);
    }

    /**
     * Open one of the certificate's report PDFs in the browser.
     *
     * The interview report is generated from the stored result when no file was uploaded.
     */
    protected function reportDocument(Certificate $certificate, string $document): Response|StreamedResponse
    {
        $report = $certificate->report;
        abort_unless((bool) $report?->hasReportFor($document), 404);

        $path = $report->{$report::REPORT_FILES[$document]};
        $filename = "{$certificate->code}-{$document}-report.pdf";

        if ($path) {
            abort_unless(Storage::disk('local')->exists($path), 404);

            return Storage::disk('local')->response($path, $filename);
        }

        return Pdf::loadView('pdf.interview-report', [
            'certificate' => $certificate,
            'title' => 'Interview Report',
            'report' => $report,
            'logoPath' => public_path('assets/images/logo-print.png'),
        ])->setPaper('a4')->setOption('isFontSubsettingEnabled', true)->stream($filename);
    }

    /**
     * Split an exported exam report into headed sections of question / paragraph blocks.
     *
     * The exam's own title, student name and mobile are left out: the PDF header shows the certificate's data instead.
     *
     * @return list<array{heading: ?string, blocks: list<list<string>>}>
     */
    private function examReportSections(string $text): array
    {
        $text = str_replace(["\r\n", "\r", "\u{FEFF}"], ["\n", "\n", ''], mb_scrub($text));
        $text = preg_replace('/\A\s*={10,}\n.*?\n={10,}\n/s', '', $text);
        $text = preg_replace('/^(Student name|Mobile)\s*:.*\n/m', '', $text);
        $text = preg_replace('/^={10,}$/m', '', $text);

        // Headings sit between two dashed lines, so splitting on them yields: intro, heading, body, heading, body, …
        $parts = preg_split('/^-{10,}\n(.+)\n-{10,}$/m', $text, flags: PREG_SPLIT_DELIM_CAPTURE);
        $sections = [['heading' => null, 'blocks' => $this->examReportBlocks($parts[0])]];

        for ($index = 1; $index < count($parts); $index += 2) {
            $sections[] = [
                'heading' => Str::of($parts[$index])->trim()->lower()->ucfirst()->replace('mcq', 'MCQ')->toString(),
                'blocks' => $this->examReportBlocks($parts[$index + 1]),
            ];
        }

        return array_values(array_filter($sections, fn (array $section): bool => $section['blocks'] !== []));
    }

    /**
     * @return list<list<string>>
     */
    private function examReportBlocks(string $body): array
    {
        return collect(preg_split('/\n\s*\n|^-{10,}$/m', $body))
            ->map(fn (string $block): array => array_values(array_filter(array_map(trim(...), explode("\n", $block)), filled(...))))
            ->filter()
            ->values()
            ->all();
    }
}
