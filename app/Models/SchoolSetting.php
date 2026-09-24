<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SchoolSetting extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'logo',
        'address',
        'phone',
        'email',
    ];

    /**
     * Get the publicly accessible URL for the school logo.
     */
    public function getLogoUrlAttribute(): ?string
    {
        if (! $this->logo) {
            return null;
        }

        if (str_starts_with($this->logo, 'http://') || str_starts_with($this->logo, 'https://')) {
            return $this->logo;
        }

        return Storage::disk('public')->url($this->logo);
    }

    /**
     * The school has exactly one settings row; create it lazily with defaults.
     */
    public static function current(): self
    {
        return static::firstOrCreate([], [
            'name' => config('app.name'),
        ]);
    }
}
