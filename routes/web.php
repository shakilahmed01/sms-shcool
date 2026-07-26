<?php

use App\Http\Controllers\Admin\AcademicSessionController;
use App\Http\Controllers\Admin\AdmissionController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\ClassSectionController;
use App\Http\Controllers\Admin\ClassSubjectController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\GuardianController;
use App\Http\Controllers\Admin\PeriodController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\SchoolSettingController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\TimetableController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
 * Admin area — only super_admin and admin roles may enter.
 * Individual routes are further gated by granular permissions.
 */
Route::middleware(['auth', 'verified', 'role:super_admin|admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/settings', [SchoolSettingController::class, 'edit'])
            ->middleware('permission:settings.view')
            ->name('settings.edit');
        Route::put('/settings', [SchoolSettingController::class, 'update'])
            ->middleware('permission:settings.update')
            ->name('settings.update');

        // Academic foundation (permissions enforced per action in each controller)
        Route::post('academic-sessions/{academic_session}/make-current', [AcademicSessionController::class, 'makeCurrent'])
            ->name('academic-sessions.make-current');
        Route::resource('academic-sessions', AcademicSessionController::class)->except('show');
        Route::resource('classes', SchoolClassController::class)->except('show');
        Route::resource('sections', SectionController::class)->except('show');
        Route::resource('subjects', SubjectController::class)->except('show');
        Route::resource('class-sections', ClassSectionController::class)->except('show');
        Route::resource('class-subjects', ClassSubjectController::class)->except('show');

        // People + enrollments (Session 3)
        Route::resource('teachers', TeacherController::class)->except('show');
        Route::resource('students', StudentController::class)->except('show');
        Route::resource('parents', GuardianController::class)->except('show');
        Route::resource('enrollments', EnrollmentController::class)->except('show');

        // Admissions (Session 4)
        Route::get('admissions/{admission}/approve', [AdmissionController::class, 'approveForm'])
            ->name('admissions.approve-form');
        Route::post('admissions/{admission}/approve', [AdmissionController::class, 'approve'])
            ->name('admissions.approve');
        Route::post('admissions/{admission}/reject', [AdmissionController::class, 'reject'])
            ->name('admissions.reject');
        Route::resource('admissions', AdmissionController::class);
    });

/*
 * Attendance — admins and teachers (class assignment limits come later).
 */
Route::middleware(['auth', 'verified', 'role:super_admin|admin|teacher'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('attendance/mark', [AttendanceController::class, 'create'])->name('attendance.create');
        Route::post('attendance/mark', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::delete('attendance/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
        Route::get('attendance/reports/daily', [AttendanceController::class, 'daily'])->name('attendance.reports.daily');
        Route::get('attendance/reports/monthly', [AttendanceController::class, 'monthly'])->name('attendance.reports.monthly');
        Route::get('attendance/reports/student', [AttendanceController::class, 'student'])->name('attendance.reports.student');
    });

/*
 * Timetable — admins manage; teachers may view.
 */
Route::middleware(['auth', 'verified', 'role:super_admin|admin|teacher'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('periods', PeriodController::class)->except('show');
        Route::resource('timetables', TimetableController::class)->except('show');
    });

require __DIR__.'/auth.php';
