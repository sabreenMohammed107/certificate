<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'Certificates' => Certificate::query()->count(),
                'Revoked' => Certificate::query()->whereNotNull('revoked_at')->count(),
                'Students' => Student::query()->count(),
                'Courses' => Course::query()->count(),
            ],
            'latestCertificates' => Certificate::query()
                ->with(['student', 'course'])
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
