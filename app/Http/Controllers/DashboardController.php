<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardService $dashboard) {}

    public function __invoke(Request $request): View
    {
        $payload = $this->dashboard->forUser($request->user());

        return view($payload['view'], [
            'role' => $payload['role'],
            ...$payload['data'],
        ]);
    }
}
