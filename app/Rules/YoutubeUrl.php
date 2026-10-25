<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class YoutubeUrl implements ValidationRule
{
    /**
     * Matches watch, youtu.be, embed, shorts, live and /v/ links on youtube.com,
     * m.youtube.com, music.youtube.com and youtube-nocookie.com.
     */
    private const PATTERN = '~^(?:https?://)?(?:(?:www|m|music)\.)?(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/)|youtube-nocookie\.com/embed/|youtu\.be/)([A-Za-z0-9_-]{11})(?:[?&#/].*)?$~i';

    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || self::videoId($value) === null) {
            $fail('The :attribute must be a YouTube video link (e.g. https://www.youtube.com/watch?v=…).');
        }
    }

    /**
     * Extract the 11-character video ID from a YouTube link, or null when it is not one.
     */
    public static function videoId(?string $url): ?string
    {
        if ($url === null || ! preg_match(self::PATTERN, trim($url), $matches)) {
            return null;
        }

        return $matches[1];
    }
}
