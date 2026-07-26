<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SubjectType;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubjectRequest;
use App\Http\Requests\UpdateSubjectRequest;
use App\Models\Subject;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class SubjectController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:academic.view', only: ['index']),
            new Middleware('permission:academic.create', only: ['create', 'store']),
            new Middleware('permission:academic.update', only: ['edit', 'update']),
            new Middleware('permission:academic.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        return view('admin.subjects.index', [
            'subjects' => Subject::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.subjects.create', ['types' => SubjectType::cases()]);
    }

    public function store(StoreSubjectRequest $request): RedirectResponse
    {
        Subject::create($request->validated());

        return redirect()->route('admin.subjects.index')->with('success', 'Subject created.');
    }

    public function edit(Subject $subject): View
    {
        return view('admin.subjects.edit', ['subject' => $subject, 'types' => SubjectType::cases()]);
    }

    public function update(UpdateSubjectRequest $request, Subject $subject): RedirectResponse
    {
        $subject->update($request->validated());

        return redirect()->route('admin.subjects.index')->with('success', 'Subject updated.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        try {
            $subject->delete();
        } catch (QueryException) {
            return redirect()->route('admin.subjects.index')->with('error', 'This subject is in use and cannot be deleted.');
        }

        return redirect()->route('admin.subjects.index')->with('success', 'Subject deleted.');
    }
}
