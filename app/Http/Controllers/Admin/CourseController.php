<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ReplacesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CourseRequest;
use App\Models\Course;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class CourseController extends Controller
{
    use ReplacesUploads;

    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.courses.index', [
            'courses' => Course::query()
                ->withCount('certificates')
                ->orderBy('sort_order')
                ->orderBy('title')
                ->paginate(15),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.courses.create', ['course' => new Course(['is_offered' => true, 'sort_order' => 0])]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CourseRequest $request): RedirectResponse
    {
        $course = $this->save($request, new Course);

        return redirect()
            ->route('admin.courses.index')
            ->with('status', "Course {$course->title} created.");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course): View
    {
        return view('admin.courses.edit', ['course' => $course]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CourseRequest $request, Course $course): RedirectResponse
    {
        $this->save($request, $course);

        return redirect()
            ->route('admin.courses.index')
            ->with('status', "Course {$course->title} updated.");
    }

    /**
     * Remove the course unless certificates were issued for it.
     */
    public function destroy(Course $course): RedirectResponse
    {
        if ($course->certificates()->exists()) {
            return back()->with('error', "Course {$course->title} has issued certificates and cannot be deleted. Mark it as not offered instead.");
        }

        $course->delete();

        return redirect()
            ->route('admin.courses.index')
            ->with('status', "Course {$course->title} deleted.");
    }

    private function save(CourseRequest $request, Course $course): Course
    {
        $course->fill($request->safe()->only(['title', 'slug', 'starts_on', 'whatsapp_number', 'is_offered', 'sort_order']));
        $course->logo_path = $this->replaceUpload($request, 'logo', $course->logo_path, 'course-logos', 'public');
        $course->syllabus_path = $this->replaceUpload($request, 'syllabus', $course->syllabus_path, 'syllabi', 'public');
        $course->save();

        return $course;
    }
}
