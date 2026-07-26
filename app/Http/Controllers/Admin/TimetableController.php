<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DayOfWeek;
use App\Enums\TeacherStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTimetableRequest;
use App\Http\Requests\UpdateTimetableRequest;
use App\Models\AcademicSession;
use App\Models\Period;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Services\TimetableService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class TimetableController extends Controller implements HasMiddleware
{
    public function __construct(private readonly TimetableService $timetables) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:timetable.view|timetable.manage', only: ['index']),
            new Middleware('permission:timetable.manage', only: ['create', 'store', 'edit', 'update', 'destroy']),
        ];
    }

    public function index(Request $request): View
    {
        $sessions = AcademicSession::orderByDesc('start_date')->get();
        $classes = SchoolClass::orderBy('numeric_order')->get();
        $sections = Section::orderBy('name')->get();

        $sessionId = (int) $request->integer('academic_session_id', AcademicSession::current()?->id ?? $sessions->first()?->id ?? 0);
        $classId = (int) $request->integer('class_id', $classes->first()?->id ?? 0);
        $sectionId = (int) $request->integer('section_id', $sections->first()?->id ?? 0);

        $grid = ($sessionId && $classId && $sectionId)
            ? $this->timetables->classGrid($sessionId, $classId, $sectionId)
            : ['days' => DayOfWeek::cases(), 'periods' => collect(), 'cells' => []];

        return view('admin.timetables.index', [
            'sessions' => $sessions,
            'classes' => $classes,
            'sections' => $sections,
            'sessionId' => $sessionId,
            'classId' => $classId,
            'sectionId' => $sectionId,
            'grid' => $grid,
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.timetables.create', array_merge($this->formOptions(), [
            'defaults' => [
                'academic_session_id' => $request->integer('academic_session_id') ?: AcademicSession::current()?->id,
                'class_id' => $request->integer('class_id') ?: null,
                'section_id' => $request->integer('section_id') ?: null,
                'day_of_week' => $request->string('day_of_week')->toString() ?: DayOfWeek::Monday->value,
                'period_id' => $request->integer('period_id') ?: null,
            ],
        ]));
    }

    public function store(StoreTimetableRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $this->timetables->create($data);

        return redirect()
            ->route('admin.timetables.index', [
                'academic_session_id' => $data['academic_session_id'],
                'class_id' => $data['class_id'],
                'section_id' => $data['section_id'],
            ])
            ->with('success', 'Timetable entry created.');
    }

    public function edit(Timetable $timetable): View
    {
        return view('admin.timetables.edit', array_merge($this->formOptions(), [
            'timetable' => $timetable,
        ]));
    }

    public function update(UpdateTimetableRequest $request, Timetable $timetable): RedirectResponse
    {
        $data = $request->validated();
        $this->timetables->update($timetable, $data);

        return redirect()
            ->route('admin.timetables.index', [
                'academic_session_id' => $data['academic_session_id'],
                'class_id' => $data['class_id'],
                'section_id' => $data['section_id'],
            ])
            ->with('success', 'Timetable entry updated.');
    }

    public function destroy(Timetable $timetable): RedirectResponse
    {
        $params = [
            'academic_session_id' => $timetable->academic_session_id,
            'class_id' => $timetable->class_id,
            'section_id' => $timetable->section_id,
        ];

        $this->timetables->delete($timetable);

        return redirect()->route('admin.timetables.index', $params)->with('success', 'Timetable entry deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'sessions' => AcademicSession::orderByDesc('start_date')->get(),
            'classes' => SchoolClass::orderBy('numeric_order')->get(),
            'sections' => Section::orderBy('name')->get(),
            'periods' => Period::query()->orderBy('sort_order')->orderBy('start_time')->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'teachers' => Teacher::query()
                ->with('user')
                ->where('status', TeacherStatus::Active)
                ->orderBy('employee_no')
                ->get(),
            'days' => DayOfWeek::cases(),
        ];
    }
}
