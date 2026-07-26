<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePeriodRequest;
use App\Http\Requests\UpdatePeriodRequest;
use App\Models\Period;
use App\Services\PeriodService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class PeriodController extends Controller implements HasMiddleware
{
    public function __construct(private readonly PeriodService $periods) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:timetable.view|timetable.manage', only: ['index']),
            new Middleware('permission:timetable.manage', only: ['create', 'store', 'edit', 'update', 'destroy']),
        ];
    }

    public function index(): View
    {
        return view('admin.periods.index', [
            'periods' => Period::query()->orderBy('sort_order')->orderBy('start_time')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.periods.create');
    }

    public function store(StorePeriodRequest $request): RedirectResponse
    {
        $this->periods->create($request->validated());

        return redirect()->route('admin.periods.index')->with('success', 'Period created.');
    }

    public function edit(Period $period): View
    {
        return view('admin.periods.edit', ['period' => $period]);
    }

    public function update(UpdatePeriodRequest $request, Period $period): RedirectResponse
    {
        $this->periods->update($period, $request->validated());

        return redirect()->route('admin.periods.index')->with('success', 'Period updated.');
    }

    public function destroy(Period $period): RedirectResponse
    {
        $this->periods->delete($period);

        return redirect()->route('admin.periods.index')->with('success', 'Period deleted.');
    }
}
