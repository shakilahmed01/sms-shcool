<?php

namespace App\Models;

use App\Enums\ParentRelation;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[Fillable(['student_id', 'parent_id', 'relation'])]
class StudentParent extends Pivot
{
    protected $table = 'student_parent';

    public $incrementing = true;

    protected function casts(): array
    {
        return [
            'relation' => ParentRelation::class,
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function guardian(): BelongsTo
    {
        return $this->belongsTo(Guardian::class, 'parent_id');
    }
}
