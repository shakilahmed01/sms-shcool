<?php

namespace App\Enums;

enum ParentRelation: string
{
    case Father = 'father';
    case Mother = 'mother';
    case Guardian = 'guardian';
    case Other = 'other';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
