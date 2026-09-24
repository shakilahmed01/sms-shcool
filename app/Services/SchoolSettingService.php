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

                if (! app()->runningUnitTests()) {
                    $oldCandidates = [
                        public_path($settings->logo),
                        public_path('storage/' . $settings->logo),
                        public_path('settings/' . basename($settings->logo)),
                    ];
                    foreach ($oldCandidates as $oldFile) {
                        if (file_exists($oldFile) && is_file($oldFile)) {
                            @unlink($oldFile);
                        }
                    }
                }
            }

            $data['logo'] = $logo->store('settings', 'public');

            // Mirror file to public/storage and public/settings in production environments
            // so Nginx/Apache can serve it directly even without symlink support
            if (! app()->runningUnitTests()) {
                try {
                    $storedPath = Storage::disk('public')->path($data['logo']);
                    if (file_exists($storedPath)) {
                        $targets = [
                            public_path('storage/' . $data['logo']),
                            public_path('settings/' . basename($data['logo'])),
                            public_path($data['logo']),
                        ];
                        foreach ($targets as $dest) {
                            if ($dest !== $storedPath) {
                                @mkdir(dirname($dest), 0755, true);
                                @copy($storedPath, $dest);
                            }
                        }
                    }
                } catch (\Throwable $e) {
                    // Ignore filesystem errors in restricted environments
                }
            }
        }

        $settings->update($data);

        return $settings;
    }
}
