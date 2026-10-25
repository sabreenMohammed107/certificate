<?php

namespace App\Models;

use Database\Factories\CertificateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['code', 'student_id', 'course_id', 'cycle_number', 'issued_on', 'certificate_path', 'report_path', 'revoked_at'])]
class Certificate extends Model
{
    /** @use HasFactory<CertificateFactory> */
    use HasFactory;

    /**
     * Remove the stored PDFs and the report (with its poster) along with the certificate.
     */
    protected static function booted(): void
    {
        static::deleting(function (Certificate $certificate): void {
            $certificate->report?->delete();
            Storage::disk('local')->delete(array_filter([$certificate->certificate_path, $certificate->report_path]));
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cycle_number' => 'integer',
            'issued_on' => 'date',
            'revoked_at' => 'datetime',
        ];
    }

    /**
     * Codes are stored upper-cased so lookups are case-insensitive.
     */
    protected function code(): Attribute
    {
        return Attribute::set(fn (string $value): string => Str::upper(trim($value)));
    }

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * @return HasOne<PerformanceReport, $this>
     */
    public function report(): HasOne
    {
        return $this->hasOne(PerformanceReport::class);
    }

    public function isRevoked(): bool
    {
        return $this->revoked_at !== null;
    }
}
