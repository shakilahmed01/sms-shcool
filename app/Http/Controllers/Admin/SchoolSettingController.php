<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateSchoolSettingRequest;
use App\Models\SchoolSetting;
use App\Services\SchoolSettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SchoolSettingController extends Controller
{
    public function __construct(private readonly SchoolSettingService $settings) {}

    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => SchoolSetting::current(),
        ]);
    }

    public function update(UpdateSchoolSettingRequest $request): RedirectResponse
    {
        $this->settings->update(
            $request->safe()->except('logo'),
            $request->file('logo'),
        );

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'settings-updated');
    }
}
