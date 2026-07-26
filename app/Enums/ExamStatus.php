<?php

namespace App\Enums;

enum ExamStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case Published = 'published';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
