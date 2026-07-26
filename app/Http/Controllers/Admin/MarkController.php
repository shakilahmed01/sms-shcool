<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EnrollmentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\EnterMarksRequest;
use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\Mark;
use App\Models\StudentEnrollment;
use App\Services\ExamService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class MarkController extends Controller implements HasMiddleware
{
    public function __construct(private readonly ExamService $exams) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:results.enter', only: ['edit', 'update']),
            new Middleware('permission:results.view|results.enter', only: ['index']),
        ];
    }

    public function index(Exam $exam, ExamSchedule $schedule): View
    {
        abort_unless($schedule->exam_id === $exam->id, 404);

        $enrollments = StudentEnrollment::query()
            ->with('student')
            ->where('class_id', $schedule->class_id)
            ->where('academic_session_id', $exam->academic_session_id)
            ->where('status', EnrollmentStatus::Active)
            ->orderBy('roll_no')
            ->get();

        $marks = Mark::query()
            ->where('exam_schedule_id', $schedule->id)
            ->get()
            ->keyBy('enrollment_id');

        return view('admin.marks.index', [
            'exam' => $exam,
            'schedule' => $schedule->load(['subject', 'schoolClass']),
            'enrollments' => $enrollments,
            'marks' => $marks,
        ]);
    }

    public function edit(Exam $exam, ExamSchedule $schedule): View
    {
        abort_unless($schedule->exam_id === $exam->id, 404);

        $enrollments = StudentEnrollment::query()
            ->with('student')
            ->where('class_id', $schedule->class_id)
            ->where('academic_session_id', $exam->academic_session_id)
            ->where('status', EnrollmentStatus::Active)
            ->orderBy('roll_no')
            ->get();

        $marks = Mark::query()
            ->where('exam_schedule_id', $schedule->id)
            ->get()
            ->keyBy('enrollment_id');

        return view('admin.marks.edit', [
            'exam' => $exam,
            'schedule' => $schedule->load(['subject', 'schoolClass']),
            'enrollments' => $enrollments,
            'marks' => $marks,
        ]);
    }

    public function update(EnterMarksRequest $request, Exam $exam, ExamSchedule $schedule): RedirectResponse
    {
        abort_unless($schedule->exam_id === $exam->id, 404);

        $this->exams->enterMarks($schedule, $request->validated('records'), $request->user());

        return redirect()
            ->route('admin.exams.schedules.marks.index', [$exam, $schedule])
            ->with('success', 'Marks saved.');
    }
}
