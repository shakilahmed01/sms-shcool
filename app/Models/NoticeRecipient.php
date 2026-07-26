<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['notice_id', 'role', 'class_id'])]
class NoticeRecipient extends Model
{
    /** @use HasFactory<\Database\Factories\NoticeRecipientFactory> */
    use HasFactory;

    public function notice(): BelongsTo
    {
        return $this->belongsTo(Notice::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }
}
