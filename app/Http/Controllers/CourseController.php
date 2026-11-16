<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;

class CourseController extends Controller
{
    /**
     * Public list of the courses open for enrollment (the same ones as the "Next courses" slider).
     */
    public function index(): View
    {
        return view('frontend.courses.index', [
            'courses' => Course::query()->offered()->get(),
        ]);
    }

    /**
     * The public pages, for search engines and the website chat assistant. Certificate pages are left out: they
     * hold students' personal details and are reached by their code only.
     */
    public function sitemap(): Response
    {
        $urls = [route('certificates.search'), route('courses.index')];

        return response()
            ->view('frontend.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }
}
