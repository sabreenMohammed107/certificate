<?php

namespace App\Enums;

enum Gender: string
{
    case Male = 'male';
    case Female = 'female';

    public function label(): string
    {
        return match ($this) {
            self::Male => 'Male',
            self::Female => 'Female',
        };
    }

    /**
     * Default avatar shown when the student has no photo, relative to the public folder.
     */
    public function avatarPath(): string
    {
        return match ($this) {
            self::Male => 'assets/images/avatars/male.png',
            self::Female => 'assets/images/avatars/female.png',
        };
    }

    /**
     * Gender options for admin select inputs, keyed by stored value.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $gender): array => [$gender->value => $gender->label()])
            ->all();
    }
}
