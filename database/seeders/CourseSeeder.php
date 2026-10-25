<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CourseSeeder extends Seeder
{
    /**
     * Courses from the des-html template. Logos and syllabi extracted from the
     * template live in public/assets and are copied to the public disk so the
     * seeded courses behave exactly like courses created in the admin panel.
     *
     * @var list<array{title: string, slug: string, asset: string|null, is_offered: bool}>
     */
    private const COURSES = [
        ['title' => 'Full-Stack Web Development', 'slug' => 'full-stack-web-development', 'asset' => null, 'is_offered' => false],
        ['title' => 'Back-End Development with Laravel', 'slug' => 'laravel-backend', 'asset' => 'laravel-backend', 'is_offered' => true],
        ['title' => 'Front-End Development with React', 'slug' => 'react-frontend', 'asset' => 'react-frontend', 'is_offered' => true],
        ['title' => 'Data Analysis with Python', 'slug' => 'data-analysis-python', 'asset' => 'data-analysis-python', 'is_offered' => true],
        ['title' => 'Mobile Apps with Flutter', 'slug' => 'flutter-mobile', 'asset' => 'flutter-mobile', 'is_offered' => true],
        ['title' => 'DevOps Essentials', 'slug' => 'devops-essentials', 'asset' => 'devops-essentials', 'is_offered' => true],
        ['title' => 'UI/UX Design Fundamentals', 'slug' => 'ui-ux-design', 'asset' => 'ui-ux-design', 'is_offered' => true],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (self::COURSES as $order => $course) {
            Course::query()->updateOrCreate(['slug' => $course['slug']], [
                'title' => $course['title'],
                'is_offered' => $course['is_offered'],
                'sort_order' => $order,
                'logo_path' => $this->copyAsset("assets/images/courses/{$course['asset']}.jpg", 'course-logos', $course['asset']),
                'syllabus_path' => $this->copyAsset("assets/files/syllabi/{$course['asset']}-syllabus.pdf", 'syllabi', $course['asset']),
            ]);
        }
    }

    private function copyAsset(string $publicPath, string $directory, ?string $asset): ?string
    {
        if ($asset === null || ! is_file(public_path($publicPath))) {
            return null;
        }

        $target = $directory.'/'.basename($publicPath);
        Storage::disk('public')->put($target, file_get_contents(public_path($publicPath)));

        return $target;
    }
}
