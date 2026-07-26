<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnrollmentStatus;
use App\Enums\ExamStatus;
use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\StudentEnrollment;
use App\Services\ExamService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class ResultController extends Controller implements HasMiddleware
{
    public function __construct(private readonly ExamService $exams) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:results.view|results.enter|results.publish'),
        ];
    }

    public function index(Request $request): View
    {
        $exams = Exam::query()
            ->with('academicSession')
            ->when(
                ! $request->user()->can('results.publish') && ! $request->user()->can('exams.manage'),
                fn ($q) => $q->where('status', ExamStatus::Published),
            )
            ->orderByDesc('start_date')
            ->get();

        return view('admin.results.index', ['exams' => $exams]);
    }

    public function show(Request $request, Exam $exam): View
    {
        $this->authorizeResultAccess($request, $exam);

        $classes = SchoolClass::orderBy('numeric_order')->get();
        $classId = (int) $request->integer('class_id', $classes->first()?->id ?? 0);

        $enrollments = StudentEnrollment::query()
            ->with(['student', 'section'])
            ->where('academic_session_id', $exam->academic_session_id)
            ->where('class_id', $classId)
            ->where('status', EnrollmentStatus::Active)
            ->orderBy('roll_no')
            ->get();

        return view('admin.results.show', [
            'exam' => $exam,
            'classes' => $classes,
            'classId' => $classId,
            'enrollments' => $enrollments,
        ]);
    }

    public function reportCard(Request $request, Exam $exam, StudentEnrollment $enrollment): View
    {
        $this->authorizeResultAccess($request, $exam);

        return view('admin.results.report-card', $this->exams->reportCard($exam, $enrollment));
    }

    public function reportCardPdf(Request $request, Exam $exam, StudentEnrollment $enrollment): SymfonyResponse
    {
        $this->authorizeResultAccess($request, $exam);

        $pdf = $this->exams->reportCardPdf($exam, $enrollment);
        $name = str_replace(' ', '-', $enrollment->student->admission_no).'-'.$exam->id.'-report-card.pdf';

        return $pdf->download($name);
    }

    private function authorizeResultAccess(Request $request, Exam $exam): void
    {
        $user = $request->user();

        if ($exam->isPublished()) {
            return;
        }

        if ($user->can('results.publish') || $user->can('exams.manage') || $user->can('results.enter')) {
            return;
        }

        abort(403);
    }
}
