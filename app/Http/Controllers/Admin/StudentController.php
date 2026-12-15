<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ReplacesUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudentRequest;
use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    use ReplacesUploads;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $students = Student::query()
            ->withCount('certificates')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('full_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->orderBy('full_name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.students.index', [
            'students' => $students,
            'search' => $search,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.students.create', ['student' => new Student]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StudentRequest $request): RedirectResponse
    {
        $student = $this->save($request, new Student);

        return redirect()
            ->route('admin.students.index')
            ->with('status', "Student {$student->full_name} created.");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student): View
    {
        return view('admin.students.edit', ['student' => $student]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StudentRequest $request, Student $student): RedirectResponse
    {
        $this->save($request, $student);

        return redirect()
            ->route('admin.students.index')
            ->with('status', "Student {$student->full_name} updated.");
    }

    /**
     * Remove the student together with their certificates.
     */
    public function destroy(Student $student): RedirectResponse
    {
        DB::transaction(function () use ($student): void {
            $student->certificates()->with('report')->get()->each->delete();
            $student->delete();
        });

        return redirect()
            ->route('admin.students.index')
            ->with('status', "Student {$student->full_name} deleted.");
    }

    private function save(StudentRequest $request, Student $student): Student
    {
        $student->fill($request->safe()->only(['full_name', 'gender', 'email', 'phone', 'linkedin_url', 'github_url']));
        $student->avatar_path = $this->replaceUpload($request, 'avatar', $student->avatar_path, 'avatars', 'public');
        $student->cv_path = $this->replaceUpload($request, 'cv', $student->cv_path, 'cvs', 'local');
        $student->save();

        return $student;
    }
}
