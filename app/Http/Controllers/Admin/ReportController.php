<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AdmissionStatus;
use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller implements HasMiddleware
{
    public function __construct(private readonly ReportService $reports) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:reports.view'),
        ];
    }

    public function index(): View
    {
        return view('admin.reports.index');
    }

    public function students(Request $request): View|Response
    {
        $filters = $this->validatedStudentFilters($request);
        $report = null;

        if ($filters['academic_session_id'] && $filters['class_id']) {
            $report = $this->reports->studentList(
                $filters['academic_session_id'],
                $filters['class_id'],
                $filters['section_id'],
            );

            if ($export = $this->exportFormat($request)) {
                $sheet = $this->reports->studentListSheet($report);

                return $export === 'xlsx'
                    ? $this->reports->downloadExcel($sheet, 'student-list.xlsx')
                    : $this->reports->downloadPdf('admin.reports.pdf.students', $report, 'student-list.pdf');
            }
        }

        return view('admin.reports.students', [
            'filters' => $filters,
            'report' => $report,
            ...$this->filterOptions(),
        ]);
    }

    public function attendanceRegister(Request $request): View|Response
    {
        $filters = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'academic_session_id' => ['nullable', 'integer', 'exists:academic_sessions,id'],
            'class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'section_id' => ['nullable', 'integer', 'exists:sections,id'],
            'export' => ['nullable', 'in:pdf,xlsx'],
        ]);

        $report = null;

        if (
            ! empty($filters['month'])
            && ! empty($filters['academic_session_id'])
            && ! empty($filters['class_id'])
            && ! empty($filters['section_id'])
        ) {
            $report = $this->reports->attendanceRegister(
                $filters['month'],
                (int) $filters['academic_session_id'],
                (int) $filters['class_id'],
                (int) $filters['section_id'],
            );

            if ($export = $this->exportFormat($request)) {
                $sheet = $this->reports->attendanceRegisterSheet($report);

                return $export === 'xlsx'
                    ? $this->reports->downloadExcel($sheet, 'attendance-register.xlsx')
                    : $this->reports->downloadPdf(
                        'admin.reports.pdf.attendance-register',
                        array_merge($report, [
                            'class' => SchoolClass::find($filters['class_id']),
                            'section' => Section::find($filters['section_id']),
                            'session' => AcademicSession::find($filters['academic_session_id']),
                        ]),
                        'attendance-register.pdf',
                        'a4',
                        'landscape',
                    );
            }
        }

        return view('admin.reports.attendance-register', [
            'filters' => $filters,
            'report' => $report,
            ...$this->filterOptions(),
        ]);
    }

    public function feeCollection(Request $request): View|Response
    {
        $filters = $request->validate([
            'period' => ['nullable', 'in:daily,monthly'],
            'date' => ['nullable', 'date'],
            'month' => ['nullable', 'date_format:Y-m'],
            'export' => ['nullable', 'in:pdf,xlsx'],
        ]);

        $period = $filters['period'] ?? 'daily';
        $report = null;

        $ready = ($period === 'daily' && ! empty($filters['date']))
            || ($period === 'monthly' && ! empty($filters['month']));

        if ($ready) {
            $report = $this->reports->feeCollection(
                $period,
                $period === 'daily' ? $filters['date'] : $filters['month'],
            );

            if ($export = $this->exportFormat($request)) {
                $sheet = $this->reports->feeCollectionSheet($report);

                return $export === 'xlsx'
                    ? $this->reports->downloadExcel($sheet, 'fee-collection.xlsx')
                    : $this->reports->downloadPdf('admin.reports.pdf.fee-collection', $report, 'fee-collection.pdf');
            }
        }

        return view('admin.reports.fee-collection', [
            'filters' => array_merge($filters, ['period' => $period]),
            'report' => $report,
        ]);
    }

    public function feeDefaulters(Request $request): View|Response
    {
        $filters = $request->validate([
            'academic_session_id' => ['nullable', 'integer', 'exists:academic_sessions,id'],
            'class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'export' => ['nullable', 'in:pdf,xlsx'],
        ]);

        $report = $this->reports->feeDefaulters(
            isset($filters['academic_session_id']) ? (int) $filters['academic_session_id'] : null,
            isset($filters['class_id']) ? (int) $filters['class_id'] : null,
        );

        if ($export = $this->exportFormat($request)) {
            $sheet = $this->reports->feeDefaultersSheet($report);

            return $export === 'xlsx'
                ? $this->reports->downloadExcel($sheet, 'fee-defaulters.xlsx')
                : $this->reports->downloadPdf('admin.reports.pdf.fee-defaulters', $report, 'fee-defaulters.pdf');
        }

        return view('admin.reports.fee-defaulters', [
            'filters' => $filters,
            'report' => $report,
            ...$this->filterOptions(),
        ]);
    }

    public function marksheets(Request $request): View|Response
    {
        $filters = $request->validate([
            'exam_id' => ['nullable', 'integer', 'exists:exams,id'],
            'class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'section_id' => ['nullable', 'integer', 'exists:sections,id'],
            'export' => ['nullable', 'in:pdf,xlsx'],
        ]);

        $report = null;

        if (! empty($filters['exam_id']) && ! empty($filters['class_id'])) {
            $report = $this->reports->marksheet(
                (int) $filters['exam_id'],
                (int) $filters['class_id'],
                isset($filters['section_id']) ? (int) $filters['section_id'] : null,
            );

            if ($export = $this->exportFormat($request)) {
                $sheet = $this->reports->marksheetSheet($report);

                return $export === 'xlsx'
                    ? $this->reports->downloadExcel($sheet, 'marksheet.xlsx')
                    : $this->reports->downloadPdf(
                        'admin.reports.pdf.marksheet',
                        $report,
                        'marksheet.pdf',
                        'a4',
                        'landscape',
                    );
            }
        }

        return view('admin.reports.marksheets', [
            'filters' => $filters,
            'report' => $report,
            'exams' => Exam::query()->with('academicSession')->orderByDesc('start_date')->get(),
            ...$this->filterOptions(),
        ]);
    }

    public function admissions(Request $request): View|Response
    {
        $filters = $request->validate([
            'academic_session_id' => ['nullable', 'integer', 'exists:academic_sessions,id'],
            'status' => ['nullable', 'in:'.implode(',', array_column(AdmissionStatus::cases(), 'value'))],
            'class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'export' => ['nullable', 'in:pdf,xlsx'],
        ]);

        $report = $this->reports->admissionRegister(
            isset($filters['academic_session_id']) ? (int) $filters['academic_session_id'] : null,
            $filters['status'] ?? null,
            isset($filters['class_id']) ? (int) $filters['class_id'] : null,
        );

        if ($export = $this->exportFormat($request)) {
            $sheet = $this->reports->admissionRegisterSheet($report);

            return $export === 'xlsx'
                ? $this->reports->downloadExcel($sheet, 'admission-register.xlsx')
                : $this->reports->downloadPdf('admin.reports.pdf.admissions', $report, 'admission-register.pdf');
        }

        return view('admin.reports.admissions', [
            'filters' => $filters,
            'report' => $report,
            'statuses' => AdmissionStatus::cases(),
            ...$this->filterOptions(),
        ]);
    }

    /**
     * @return array{academic_session_id: ?int, class_id: ?int, section_id: ?int}
     */
    private function validatedStudentFilters(Request $request): array
    {
        $filters = $request->validate([
            'academic_session_id' => ['nullable', 'integer', 'exists:academic_sessions,id'],
            'class_id' => ['nullable', 'integer', 'exists:classes,id'],
            'section_id' => ['nullable', 'integer', 'exists:sections,id'],
            'export' => ['nullable', 'in:pdf,xlsx'],
        ]);

        return [
            'academic_session_id' => isset($filters['academic_session_id']) ? (int) $filters['academic_session_id'] : null,
            'class_id' => isset($filters['class_id']) ? (int) $filters['class_id'] : null,
            'section_id' => isset($filters['section_id']) ? (int) $filters['section_id'] : null,
        ];
    }

    private function exportFormat(Request $request): ?string
    {
        $format = $request->query('export');

        return in_array($format, ['pdf', 'xlsx'], true) ? $format : null;
    }

    /**
     * @return array{sessions: \Illuminate\Support\Collection, classes: \Illuminate\Support\Collection, sections: \Illuminate\Support\Collection, currentSession: ?AcademicSession}
     */
    private function filterOptions(): array
    {
        return [
            'sessions' => AcademicSession::query()->orderByDesc('start_date')->get(),
            'classes' => SchoolClass::query()->orderBy('numeric_order')->get(),
            'sections' => Section::query()->orderBy('name')->get(),
            'currentSession' => AcademicSession::query()->where('is_current', true)->first(),
        ];
    }
}
