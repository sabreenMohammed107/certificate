<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CourseController;
use App\Models\PerformanceReport;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public certificate verification
|--------------------------------------------------------------------------
*/

Route::get('/', [CertificateController::class, 'search'])->name('certificates.search');
Route::get('courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('sitemap.xml', [CourseController::class, 'sitemap'])->name('sitemap');

Route::controller(CertificateController::class)
    ->prefix('certificates/{certificate:code}')
    ->name('certificates.')
    ->group(function () {
        Route::get('/', 'show')->name('show');
        Route::get('certificate.pdf', 'downloadCertificate')->name('pdf');
        Route::get('report.pdf', 'downloadReport')->name('report.pdf');
        Route::get('reports/{document}.pdf', 'showReportDocument')
            ->whereIn('document', array_keys(PerformanceReport::REPORT_FILES))
            ->name('reports.show');
        Route::get('cv', 'downloadCv')->name('cv');
    });

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'create'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::post('logout', [Admin\AuthController::class, 'destroy'])->name('logout');

        Route::get('certificates/{certificate}/certificate.pdf', [Admin\DocumentController::class, 'certificate'])->name('certificates.pdf');
        Route::get('certificates/{certificate}/report.pdf', [Admin\DocumentController::class, 'report'])->name('certificates.report');
        Route::get('certificates/{certificate}/reports/{document}.pdf', [Admin\DocumentController::class, 'reportFile'])
            ->whereIn('document', array_keys(PerformanceReport::REPORT_FILES))
            ->name('certificates.reports.show');
        Route::get('students/{student}/cv', [Admin\DocumentController::class, 'cv'])->name('students.cv');

        Route::resource('certificates', Admin\CertificateController::class)->except('show');
        Route::resource('students', Admin\StudentController::class)->except('show');
        Route::resource('courses', Admin\CourseController::class)->except('show');
    });
});
