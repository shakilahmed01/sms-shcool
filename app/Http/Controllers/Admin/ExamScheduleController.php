<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExamScheduleRequest;
use App\Http\Requests\UpdateExamScheduleRequest;
use App\Models\ClassSubject;
use App\Models\Exam;
use App\Models\ExamSchedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Services\ExamService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class ExamScheduleController extends Controller implements HasMiddleware
{
    public function __construct(private readonly ExamService $exams) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:exams.manage'),
        ];
    }

    public function create(Exam $exam): View
    {
        return view('admin.exam-schedules.create', $this->formData($exam));
    }

    public function store(StoreExamScheduleRequest $request, Exam $exam): RedirectResponse
    {
        $this->exams->createSchedule($exam, $request->validated());

        return redirect()->route('admin.exams.show', $exam)->with('success', 'Schedule added.');
    }

    public function edit(Exam $exam, ExamSchedule $schedule): View
    {
        abort_unless($schedule->exam_id === $exam->id, 404);

        return view('admin.exam-schedules.edit', array_merge($this->formData($exam), [
            'schedule' => $schedule,
        ]));
    }

    public function update(UpdateExamScheduleRequest $request, Exam $exam, ExamSchedule $schedule): RedirectResponse
    {
        abort_unless($schedule->exam_id === $exam->id, 404);
        $this->exams->updateSchedule($schedule, $request->validated());

        return redirect()->route('admin.exams.show', $exam)->with('success', 'Schedule updated.');
    }

    public function destroy(Exam $exam, ExamSchedule $schedule): RedirectResponse
    {
        abort_unless($schedule->exam_id === $exam->id, 404);
        $this->exams->deleteSchedule($schedule);

        return redirect()->route('admin.exams.show', $exam)->with('success', 'Schedule deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formData(Exam $exam): array
    {
        $classSubjects = ClassSubject::query()
            ->where('academic_session_id', $exam->academic_session_id)
            ->get()
            ->groupBy('class_id');

        return [
            'exam' => $exam,
            'classes' => SchoolClass::orderBy('numeric_order')->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'classSubjects' => $classSubjects,
        ];
    }
}
