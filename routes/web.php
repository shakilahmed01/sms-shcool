<?php

use App\Http\Controllers\Admin\AcademicSessionController;
use App\Http\Controllers\Admin\AdmissionController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\ClassSectionController;
use App\Http\Controllers\Admin\ClassSubjectController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\ExamScheduleController;
use App\Http\Controllers\Admin\FeeStructureController;
use App\Http\Controllers\Admin\FeeTypeController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\GuardianController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\MarkController;
use App\Http\Controllers\Admin\NoticeController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\PeriodController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ResultController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\SchoolSettingController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\TimetableController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NoticeBoardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/notices', [NoticeBoardController::class, 'index'])->name('notices.index');
    Route::get('/notices/{notice}', [NoticeBoardController::class, 'show'])->name('notices.show');
});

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

/*
 * Exams & results — admins manage/publish; teachers view exams and enter marks.
 */
Route::middleware(['auth', 'verified', 'role:super_admin|admin|teacher'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::post('exams/{exam}/activate', [ExamController::class, 'activate'])->name('exams.activate');
        Route::post('exams/{exam}/publish', [ExamController::class, 'publish'])->name('exams.publish');
        Route::post('exams/{exam}/unpublish', [ExamController::class, 'unpublish'])->name('exams.unpublish');
        Route::resource('exams', ExamController::class);

        Route::resource('exams.schedules', ExamScheduleController::class)
            ->except(['index', 'show'])
            ->parameters(['schedules' => 'schedule']);

        Route::get('exams/{exam}/schedules/{schedule}/marks', [MarkController::class, 'index'])
            ->name('exams.schedules.marks.index');
        Route::get('exams/{exam}/schedules/{schedule}/marks/edit', [MarkController::class, 'edit'])
            ->name('exams.schedules.marks.edit');
        Route::put('exams/{exam}/schedules/{schedule}/marks', [MarkController::class, 'update'])
            ->name('exams.schedules.marks.update');

        Route::get('results', [ResultController::class, 'index'])->name('results.index');
        Route::get('results/{exam}', [ResultController::class, 'show'])->name('results.show');
        Route::get('results/{exam}/enrollments/{enrollment}/report-card', [ResultController::class, 'reportCard'])
            ->name('results.report-card');
        Route::get('results/{exam}/enrollments/{enrollment}/report-card.pdf', [ResultController::class, 'reportCardPdf'])
            ->name('results.report-card.pdf');

        Route::resource('grades', GradeController::class)->except('show');
    });

/*
 * Fees & payments — admins and accountants.
 */
Route::middleware(['auth', 'verified', 'role:super_admin|admin|accountant'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('fee-types', FeeTypeController::class)->except('show');
        Route::resource('fee-structures', FeeStructureController::class)->except('show');
        Route::resource('invoices', InvoiceController::class)->except(['edit', 'update']);
        Route::get('payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
        Route::resource('payments', PaymentController::class)->except(['edit', 'update']);
    });

/*
 * Notices management — admins.
 */
Route::middleware(['auth', 'verified', 'role:super_admin|admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::post('notices/{notice}/publish', [NoticeController::class, 'publish'])->name('notices.publish');
        Route::post('notices/{notice}/unpublish', [NoticeController::class, 'unpublish'])->name('notices.unpublish');
        Route::resource('notices', NoticeController::class);
    });

/*
 * Reports & exports — admins and accountants (reports.view).
 */
Route::middleware(['auth', 'verified', 'role:super_admin|admin|accountant'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/students', [ReportController::class, 'students'])->name('reports.students');
        Route::get('reports/attendance-register', [ReportController::class, 'attendanceRegister'])->name('reports.attendance-register');
        Route::get('reports/fee-collection', [ReportController::class, 'feeCollection'])->name('reports.fee-collection');
        Route::get('reports/fee-defaulters', [ReportController::class, 'feeDefaulters'])->name('reports.fee-defaulters');
        Route::get('reports/marksheets', [ReportController::class, 'marksheets'])->name('reports.marksheets');
        Route::get('reports/admissions', [ReportController::class, 'admissions'])->name('reports.admissions');
    });

require __DIR__.'/auth.php';

/*
 * Fallback media routes for production environments where symlinks are missing, broken, or files are in public/storage.
 */
Route::get('/storage/{path}', function (string $path) {
    $candidates = [
        storage_path('app/public/' . $path),
        public_path('storage/' . $path),
        public_path($path),
    ];

    foreach ($candidates as $file) {
        if (file_exists($file) && is_file($file)) {
            return response()->file($file);
        }
    }

    abort(404);
})->where('path', '.*');

Route::get('/settings/{path}', function (string $path) {
    $candidates = [
        public_path('settings/' . $path),
        storage_path('app/public/settings/' . $path),
        public_path('storage/settings/' . $path),
    ];

    foreach ($candidates as $file) {
        if (file_exists($file) && is_file($file)) {
            return response()->file($file);
        }
    }

    abort(404);
})->where('path', '.*');

Route::get('/students/{path}', function (string $path) {
    $candidates = [
        public_path('students/' . $path),
        storage_path('app/public/students/' . $path),
        public_path('storage/students/' . $path),
    ];

    foreach ($candidates as $file) {
        if (file_exists($file) && is_file($file)) {
            return response()->file($file);
        }
    }

    abort(404);
})->where('path', '.*');

