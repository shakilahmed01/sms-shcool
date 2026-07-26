<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAcademicSessionRequest;
use App\Http\Requests\UpdateAcademicSessionRequest;
use App\Models\AcademicSession;
use App\Services\AcademicSessionService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class AcademicSessionController extends Controller implements HasMiddleware
{
    public function __construct(private readonly AcademicSessionService $sessions) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:academic.view', only: ['index']),
            new Middleware('permission:academic.create', only: ['create', 'store']),
            new Middleware('permission:academic.update', only: ['edit', 'update', 'makeCurrent']),
            new Middleware('permission:academic.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        return view('admin.academic-sessions.index', [
            'sessions' => AcademicSession::orderByDesc('start_date')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.academic-sessions.create');
    }

    public function store(StoreAcademicSessionRequest $request): RedirectResponse
    {
        $this->sessions->create($request->validated());

        return redirect()->route('admin.academic-sessions.index')->with('success', 'Session created.');
    }

    public function edit(AcademicSession $academicSession): View
    {
        return view('admin.academic-sessions.edit', ['session' => $academicSession]);
    }

    public function update(UpdateAcademicSessionRequest $request, AcademicSession $academicSession): RedirectResponse
    {
        $this->sessions->update($academicSession, $request->validated());

        return redirect()->route('admin.academic-sessions.index')->with('success', 'Session updated.');
    }

    public function makeCurrent(AcademicSession $academicSession): RedirectResponse
    {
        $this->sessions->makeCurrent($academicSession);

        return redirect()->route('admin.academic-sessions.index')->with('success', "{$academicSession->name} is now the current session.");
    }

    public function destroy(AcademicSession $academicSession): RedirectResponse
    {
        try {
            $result = $this->sessions->delete($academicSession);
        } catch (QueryException) {
            return redirect()->route('admin.academic-sessions.index')->with('error', 'This session is in use and cannot be deleted.');
        }

        return redirect()->route('admin.academic-sessions.index')
            ->with($result['deleted'] ? 'success' : 'error', $result['message']);
    }
}
