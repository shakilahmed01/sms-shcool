<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSectionRequest;
use App\Http\Requests\UpdateSectionRequest;
use App\Models\Section;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class SectionController extends Controller implements HasMiddleware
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
        return view('admin.sections.index', [
            'sections' => Section::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.sections.create');
    }

    public function store(StoreSectionRequest $request): RedirectResponse
    {
        Section::create($request->validated());

        return redirect()->route('admin.sections.index')->with('success', 'Section created.');
    }

    public function edit(Section $section): View
    {
        return view('admin.sections.edit', ['section' => $section]);
    }

    public function update(UpdateSectionRequest $request, Section $section): RedirectResponse
    {
        $section->update($request->validated());

        return redirect()->route('admin.sections.index')->with('success', 'Section updated.');
    }

    public function destroy(Section $section): RedirectResponse
    {
        try {
            $section->delete();
        } catch (QueryException) {
            return redirect()->route('admin.sections.index')->with('error', 'This section is in use and cannot be deleted.');
        }

        return redirect()->route('admin.sections.index')->with('success', 'Section deleted.');
    }
}
