<?php

namespace App\Providers;

use App\Models\AcademicSession;
use App\Models\Admission;
use App\Models\Attendance;
use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\FeeStructure;
use App\Models\FeeType;
use App\Models\Grade;
use App\Models\Guardian;
use App\Models\Invoice;
use App\Models\Mark;
use App\Models\Notice;
use App\Models\Payment;
use App\Models\Period;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Models\User;
use App\Policies\AdmissionPolicy;
use App\Policies\AttendancePolicy;
use App\Policies\ExamPolicy;
use App\Policies\ExamSchedulePolicy;
use App\Policies\FeeStructurePolicy;
use App\Policies\FeeTypePolicy;
use App\Policies\GradePolicy;
use App\Policies\GuardianPolicy;
use App\Policies\InvoicePolicy;
use App\Policies\MarkPolicy;
use App\Policies\NoticePolicy;
use App\Policies\PaymentPolicy;
use App\Policies\PeriodPolicy;
use App\Policies\StudentEnrollmentPolicy;
use App\Policies\StudentPolicy;
use App\Policies\TeacherPolicy;
use App\Policies\TimetablePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // super_admin bypasses all permission checks.
        Gate::before(function (User $user, string $ability) {
            return $user->hasRole('super_admin') ? true : null;
        });

        View::composer('layouts.*', function ($view) {
            $user = auth()->user();
            $recentNotices = $user
                ? rescue(fn () => app(\App\Services\NoticeService::class)->visibleFor($user, 5), collect())
                : collect();

            $view->with([
                'school' => rescue(fn () => SchoolSetting::current(), null),
                'currentSession' => rescue(fn () => AcademicSession::query()->where('is_current', true)->first(), null),
                'recentNotices' => $recentNotices,
            ]);
        });

        Gate::policy(Teacher::class, TeacherPolicy::class);
        Gate::policy(Student::class, StudentPolicy::class);
        Gate::policy(Guardian::class, GuardianPolicy::class);
        Gate::policy(StudentEnrollment::class, StudentEnrollmentPolicy::class);
        Gate::policy(Admission::class, AdmissionPolicy::class);
        Gate::policy(Attendance::class, AttendancePolicy::class);
        Gate::policy(Period::class, PeriodPolicy::class);
        Gate::policy(Timetable::class, TimetablePolicy::class);
        Gate::policy(Exam::class, ExamPolicy::class);
        Gate::policy(ExamSchedule::class, ExamSchedulePolicy::class);
        Gate::policy(Mark::class, MarkPolicy::class);
        Gate::policy(Grade::class, GradePolicy::class);
        Gate::policy(FeeType::class, FeeTypePolicy::class);
        Gate::policy(FeeStructure::class, FeeStructurePolicy::class);
        Gate::policy(Invoice::class, InvoicePolicy::class);
        Gate::policy(Payment::class, PaymentPolicy::class);
        Gate::policy(Notice::class, NoticePolicy::class);
    }
}
