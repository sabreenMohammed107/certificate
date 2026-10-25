<?php

namespace Tests\Unit;

use App\Rules\YoutubeUrl;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class YoutubeUrlTest extends TestCase
{
    /**
     * @return array<string, array{string}>
     */
    public static function validLinks(): array
    {
        return [
            'watch' => ['https://www.youtube.com/watch?v=dQw4w9WgXcQ'],
            'watch with extra params' => ['https://www.youtube.com/watch?feature=share&v=dQw4w9WgXcQ&t=42s'],
            'mobile' => ['https://m.youtube.com/watch?v=dQw4w9WgXcQ'],
            'short link' => ['https://youtu.be/dQw4w9WgXcQ?si=abc123'],
            'embed' => ['https://www.youtube.com/embed/dQw4w9WgXcQ'],
            'nocookie embed' => ['https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ'],
            'shorts' => ['https://youtube.com/shorts/dQw4w9WgXcQ'],
            'live' => ['https://www.youtube.com/live/dQw4w9WgXcQ?feature=shared'],
            'no scheme' => ['youtube.com/watch?v=dQw4w9WgXcQ'],
        ];
    }

    #[DataProvider('validLinks')]
    public function test_it_extracts_the_video_id_from_youtube_links(string $url): void
    {
        $this->assertSame('dQw4w9WgXcQ', YoutubeUrl::videoId($url));
    }

    /**
     * @return array<string, array{string|null}>
     */
    public static function invalidLinks(): array
    {
        return [
            'null' => [null],
            'vimeo' => ['https://vimeo.com/76979871'],
            'mp4 file' => ['https://example.com/interview.mp4'],
            'channel' => ['https://www.youtube.com/@laravelphp'],
            'look-alike domain' => ['https://youtube.com.evil.test/watch?v=dQw4w9WgXcQ'],
            'short id' => ['https://youtu.be/abc'],
        ];
    }

    #[DataProvider('invalidLinks')]
    public function test_it_rejects_other_links(?string $url): void
    {
        $this->assertNull(YoutubeUrl::videoId($url));
    }
}
