<?php

namespace App\Enums;

enum SubjectType: string
{
    case Theory = 'theory';
    case Practical = 'practical';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
