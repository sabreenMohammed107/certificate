<?php

namespace App\Enums;

enum InterviewGrade: string
{
    case Perfect = 'perfect';
    case Excellent = 'excellent';
    case VeryGood = 'very_good';
    case Good = 'good';
    case Pass = 'pass';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Perfect => 'Perfect',
            self::Excellent => 'Excellent',
            self::VeryGood => 'Very Good',
            self::Good => 'Good',
            self::Pass => 'Pass',
            self::Failed => 'Failed',
        };
    }

    /**
     * Tailwind classes for the interview score card on the certificate page.
     */
    public function cardClasses(): string
    {
        return match ($this) {
            self::Perfect => 'grade-perfect text-white',
            self::Excellent => 'bg-emerald-600 text-white',
            self::VeryGood => 'bg-teal-600 text-white',
            self::Good => 'bg-sky-600 text-white',
            self::Pass => 'bg-slate-500 text-white',
            self::Failed => 'bg-red-700 text-white',
        };
    }

    /**
     * Solid color for the grade in the PDF report (matches the card colors on the certificate page).
     */
    public function hexColor(): string
    {
        return match ($this) {
            self::Perfect => '#d97706',
            self::Excellent => '#059669',
            self::VeryGood => '#0d9488',
            self::Good => '#0284c7',
            self::Pass => '#64748b',
            self::Failed => '#b91c1c',
        };
    }

    /**
     * Grade options for admin select inputs, keyed by stored value.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $grade): array => [$grade->value => $grade->label()])
            ->all();
    }
}
