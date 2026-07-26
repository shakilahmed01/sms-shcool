<?php

namespace App\Services;

use App\Models\SchoolSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SchoolSettingService
{
    /**
     * Update the school settings, replacing the stored logo when a new one is uploaded.
     *
     * @param  array{name: string, address: ?string, phone: ?string, email: ?string}  $data
     */
    public function update(array $data, ?UploadedFile $logo = null): SchoolSetting
    {
        $settings = SchoolSetting::current();

        if ($logo !== null) {
            if ($settings->logo) {
                Storage::disk('public')->delete($settings->logo);
            }

            $data['logo'] = $logo->store('settings', 'public');
        }

        $settings->update($data);

        return $settings;
    }
}
