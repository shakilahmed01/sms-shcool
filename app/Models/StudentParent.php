<?php

namespace App\Models;

use App\Enums\ParentRelation;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class StudentParent extends Pivot
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'student_id',
        'parent_id',
        'relation',
    ];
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
