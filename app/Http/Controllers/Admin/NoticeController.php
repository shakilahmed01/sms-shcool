<?php

namespace App\Http\Controllers\Admin;

use App\Enums\NoticeAudience;
use App\Http\Controllers\Concerns\InteractsWithListFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNoticeRequest;
use App\Http\Requests\UpdateNoticeRequest;
use App\Models\Notice;
use App\Models\SchoolClass;
use App\Services\NoticeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class NoticeController extends Controller implements HasMiddleware
{
    use InteractsWithListFilters;

    public function __construct(private readonly NoticeService $notices) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:notices.manage'),
        ];
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'audience' => ['nullable', 'in:'.implode(',', array_column(NoticeAudience::cases(), 'value'))],
            'published' => ['nullable', 'in:1,0'],
        ]);

        $notices = Notice::query()
            ->with(['creator', 'recipients.schoolClass'])
            ->when($filters['audience'] ?? null, fn ($q, $audience) => $q->where('audience', $audience))
            ->when(($filters['published'] ?? null) === '1', fn ($q) => $q->whereNotNull('published_at'))
            ->when(($filters['published'] ?? null) === '0', fn ($q) => $q->whereNull('published_at'))
            ->when($filters['q'] ?? null, function ($q, $search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('title', 'like', "%{$search}%")
                        ->orWhere('body', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate($this->listPerPage())
            ->withQueryString();

        return view('admin.notices.index', [
            'notices' => $notices,
            'filters' => $filters,
            'audiences' => NoticeAudience::cases(),
        ]);
    }

    public function create(): View
    {
        return view('admin.notices.create', $this->formOptions());
    }

    public function store(StoreNoticeRequest $request): RedirectResponse
    {
        $notice = $this->notices->create($request->validated(), $request->user());

        return redirect()->route('admin.notices.show', $notice)->with('success', 'Notice created.');
    }

    public function show(Notice $notice): View
    {
        $notice->load(['creator', 'recipients.schoolClass']);

        return view('admin.notices.show', ['notice' => $notice]);
    }

    public function edit(Notice $notice): View
    {
        $notice->load('recipients');

        return view('admin.notices.edit', array_merge($this->formOptions(), [
            'notice' => $notice,
        ]));
    }

    public function update(UpdateNoticeRequest $request, Notice $notice): RedirectResponse
    {
        $this->notices->update($notice, $request->validated());

        return redirect()->route('admin.notices.show', $notice)->with('success', 'Notice updated.');
    }

    public function destroy(Notice $notice): RedirectResponse
    {
        $this->notices->delete($notice);

        return redirect()->route('admin.notices.index')->with('success', 'Notice deleted.');
    }

    public function publish(Notice $notice): RedirectResponse
    {
        $this->notices->publish($notice);

        return back()->with('success', 'Notice published.');
    }

    public function unpublish(Notice $notice): RedirectResponse
    {
        $this->notices->unpublish($notice);

        return back()->with('success', 'Notice unpublished.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'audiences' => NoticeAudience::cases(),
            'roles' => ['teacher', 'student', 'parent', 'accountant', 'admin'],
            'classes' => SchoolClass::orderBy('numeric_order')->get(),
        ];
    }
}
