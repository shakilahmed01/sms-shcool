<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use App\Services\NoticeService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\View\View;

class NoticeBoardController extends Controller implements HasMiddleware
{
    public function __construct(private readonly NoticeService $notices) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:notices.view|notices.manage'),
        ];
    }

    public function index(Request $request): View
    {
        $user = $request->user();

        $notices = $user->can('notices.manage')
            ? Notice::with(['creator', 'recipients.schoolClass'])
                ->whereNotNull('published_at')
                ->where('published_at', '<=', now())
                ->orderByDesc('published_at')
                ->paginate(15)
            : $this->notices->visibleQuery($user)
                ->with(['creator', 'recipients.schoolClass'])
                ->orderByDesc('published_at')
                ->paginate(15);

        return view('notices.index', ['notices' => $notices]);
    }

    public function show(Request $request, Notice $notice): View
    {
        abort_unless($request->user()->can('view', $notice), 403);

        $notice->load(['creator', 'recipients.schoolClass']);

        return view('notices.show', ['notice' => $notice]);
    }
}
