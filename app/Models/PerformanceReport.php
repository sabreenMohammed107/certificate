<?php

namespace App\Models;

use App\Enums\InterviewGrade;
use App\Rules\YoutubeUrl;
use Database\Factories\PerformanceReportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'attendance', 'lab_assignments', 'case_study_assignments', 'mid_exam', 'final_exam',
    'mid_exam_report_path', 'final_exam_report_path',
    'interview_grade', 'interview_score', 'interview_note', 'interviewer_name', 'interviewer_title',
    'interview_video_url', 'interview_poster_path', 'interview_report_path',
])]
class PerformanceReport extends Model
{
    /** @use HasFactory<PerformanceReportFactory> */
    use HasFactory;

    /**
     * Progress-bar metrics shown on the certificate page, keyed by column.
     *
     * @var array<string, string>
     */
    public const PROGRESS_METRICS = [
        'lab_assignments' => 'Lab Assignments',
        'case_study_assignments' => 'Case Study Assignments',
    ];

    /**
     * Score-card metrics shown on the certificate page, keyed by column.
     *
     * @var array<string, string>
     */
    public const EXAM_METRICS = [
        'mid_exam' => 'Mid Exam',
        'final_exam' => 'Final Exam',
    ];

    /**
     * Columns holding the private report PDFs, keyed by the document name used in URLs.
     *
     * @var array<string, string>
     */
    public const REPORT_FILES = [
        'mid-exam' => 'mid_exam_report_path',
        'final-exam' => 'final_exam_report_path',
        'interview' => 'interview_report_path',
    ];

    /**
     * Percentages averaged into the overall progress; missing ones are left out.
     *
     * @var list<string>
     */
    public const OVERALL_PROGRESS_METRICS = ['mid_exam', 'final_exam', 'interview_score'];

    protected static function booted(): void
    {
        static::deleted(function (PerformanceReport $report): void {
            if ($report->interview_poster_path) {
                Storage::disk('public')->delete($report->interview_poster_path);
            }

            Storage::disk('local')->delete(array_filter($report->only(array_values(self::REPORT_FILES))));
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'attendance' => 'integer',
            'lab_assignments' => 'integer',
            'case_study_assignments' => 'integer',
            'mid_exam' => 'integer',
            'final_exam' => 'integer',
            'interview_grade' => InterviewGrade::class,
            'interview_score' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Certificate, $this>
     */
    public function certificate(): BelongsTo
    {
        return $this->belongsTo(Certificate::class);
    }

    /**
     * Average of the available mid exam, final exam and interview percentages, or null when there are none.
     */
    protected function overallProgress(): Attribute
    {
        return Attribute::get(function (): ?int {
            $average = collect($this->only(self::OVERALL_PROGRESS_METRICS))->whereNotNull()->avg();

            return $average === null ? null : (int) round($average);
        });
    }

    /**
     * Progress bars that have a value, overall progress (with its grade) first.
     *
     * @return list<array{label: string, percentage: int, grade: ?string}>
     */
    public function progressBars(): array
    {
        $overall = $this->overall_progress;

        return collect(self::PROGRESS_METRICS)
            ->map(fn (string $label, string $field): array => ['label' => $label, 'percentage' => $this->{$field}, 'grade' => null])
            ->prepend([
                'label' => 'Overall Progress',
                'percentage' => $overall,
                'grade' => $overall === null ? null : InterviewGrade::fromPercentage($overall)->label(),
            ])
            ->whereNotNull('percentage')
            ->values()
            ->all();
    }

    /**
     * Whether any progress bar or score card has a value to show.
     */
    public function hasScores(): bool
    {
        return collect(array_keys(self::PROGRESS_METRICS + self::EXAM_METRICS))
            ->push('interview_grade', 'interview_score')
            ->contains(fn (string $field): bool => filled($this->{$field}));
    }

    public function hasInterview(): bool
    {
        return $this->hasInterviewResult() || $this->youtube_id !== null;
    }

    /**
     * Whether the interviewer left a grade, a score or a note.
     */
    public function hasInterviewResult(): bool
    {
        return $this->interview_grade !== null || $this->interview_score !== null || filled($this->interview_note);
    }

    /**
     * Whether a report can be opened: an uploaded PDF, or an interview result to generate one from.
     */
    public function hasReportFor(string $document): bool
    {
        return filled($this->{self::REPORT_FILES[$document]})
            || ($document === 'interview' && $this->hasInterviewResult());
    }

    /**
     * ID of the interview's YouTube video, or null when no valid link is stored.
     */
    protected function youtubeId(): Attribute
    {
        return Attribute::get(fn (): ?string => YoutubeUrl::videoId($this->interview_video_url));
    }

    /**
     * Privacy-enhanced embed URL that starts playing once loaded (it is only loaded on click).
     */
    protected function youtubeEmbedUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->youtube_id
            ? "https://www.youtube-nocookie.com/embed/{$this->youtube_id}?autoplay=1&rel=0&modestbranding=1"
            : null);
    }

    protected function youtubeWatchUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->youtube_id ? "https://www.youtube.com/watch?v={$this->youtube_id}" : null);
    }

    /**
     * Cover image for the video: the uploaded poster, else YouTube's thumbnail, else the academy poster.
     */
    protected function interviewPosterUrl(): Attribute
    {
        return Attribute::get(fn (): string => match (true) {
            (bool) $this->interview_poster_path => Storage::disk('public')->url($this->interview_poster_path),
            $this->youtube_id !== null => "https://i.ytimg.com/vi/{$this->youtube_id}/hqdefault.jpg",
            default => asset('assets/images/interview-poster.jpg'),
        });
    }
}
