<?php

namespace App\Models;

use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['title', 'slug', 'logo_path', 'syllabus_path', 'starts_on', 'whatsapp_number', 'is_offered', 'sort_order'])]
class Course extends Model
{
    /** @use HasFactory<CourseFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::deleted(function (Course $course): void {
            Storage::disk('public')->delete(array_filter([$course->logo_path, $course->syllabus_path]));
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'is_offered' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return HasMany<Certificate, $this>
     */
    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    /**
     * Courses currently open for enrollment, in display order.
     *
     * @param  Builder<Course>  $query
     */
    #[Scope]
    protected function offered(Builder $query): void
    {
        $query->where('is_offered', true)->orderBy('sort_order')->orderBy('title');
    }

    protected function logoUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->logo_path ? Storage::disk('public')->url($this->logo_path) : null);
    }

    protected function syllabusUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->syllabus_path ? Storage::disk('public')->url($this->syllabus_path) : null);
    }

    /**
     * WhatsApp deep link with a pre-filled enquiry about this course.
     *
     * Uses the course's own number, falling back to the academy-wide number.
     */
    public function enquiryUrl(): ?string
    {
        $number = preg_replace('/\D+/', '', (string) ($this->whatsapp_number ?: config('academy.whatsapp_number')));

        if ($number === '') {
            return null;
        }

        return 'https://wa.me/'.$number.'?text='.rawurlencode("Hi, I'm interested in the {$this->title} course.");
    }
}
