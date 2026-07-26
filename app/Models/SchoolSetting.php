<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'logo', 'address', 'phone', 'email'])]
class SchoolSetting extends Model
{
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
