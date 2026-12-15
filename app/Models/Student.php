<?php

namespace App\Models;

use App\Enums\Gender;
use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['full_name', 'gender', 'email', 'phone', 'linkedin_url', 'github_url', 'avatar_path', 'cv_path'])]
class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::deleted(function (Student $student): void {
            if ($student->avatar_path) {
                Storage::disk('public')->delete($student->avatar_path);
            }

            if ($student->cv_path) {
                Storage::disk('local')->delete($student->cv_path);
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'gender' => Gender::class,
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
     * First letters of the first two names (e.g. "Mariam Adel Hassan" → "MA"), shown when there is no avatar to display.
     */
    protected function initials(): Attribute
    {
        return Attribute::get(fn (): string => Str::upper(
            collect(preg_split('/\s+/', trim($this->full_name)) ?: [])
                ->take(2)
                ->map(fn (string $part): string => Str::substr($part, 0, 1))
                ->implode('')
        ));
    }

    protected function avatarUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->avatar_path ? Storage::disk('public')->url($this->avatar_path) : null);
    }

    /**
     * Picture to display: the uploaded photo, else the default avatar for the student's gender.
     */
    protected function displayAvatarUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->avatar_url ?? ($this->gender ? asset($this->gender->avatarPath()) : null));
    }

    protected function whatsappUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->phone ? 'https://wa.me/'.preg_replace('/\D+/', '', $this->phone) : null);
    }
}
