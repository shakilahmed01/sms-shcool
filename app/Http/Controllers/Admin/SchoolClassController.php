<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSchoolClassRequest;
use App\Http\Requests\UpdateSchoolClassRequest;
use App\Models\SchoolClass;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class SchoolClassController extends Controller implements HasMiddleware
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
        return view('admin.classes.index', [
            'classes' => SchoolClass::orderBy('numeric_order')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.classes.create');
    }

    public function store(StoreSchoolClassRequest $request): RedirectResponse
    {
        SchoolClass::create($request->validated());

        return redirect()->route('admin.classes.index')->with('success', 'Class created.');
    }

    public function edit(SchoolClass $class): View
    {
        return view('admin.classes.edit', ['class' => $class]);
    }

    public function update(UpdateSchoolClassRequest $request, SchoolClass $class): RedirectResponse
    {
        $class->update($request->validated());

        return redirect()->route('admin.classes.index')->with('success', 'Class updated.');
    }

    public function destroy(SchoolClass $class): RedirectResponse
    {
        try {
            $class->delete();
        } catch (QueryException) {
            return redirect()->route('admin.classes.index')->with('error', 'This class is in use and cannot be deleted.');
        }

        return redirect()->route('admin.classes.index')->with('success', 'Class deleted.');
    }
}
