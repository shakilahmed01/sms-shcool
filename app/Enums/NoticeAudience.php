<?php

namespace App\Enums;

enum NoticeAudience: string
{
    case All = 'all';
    case Role = 'role';
    case SchoolClass = 'class';

    public function label(): string
    {
        return match ($this) {
            self::All => 'Everyone',
            self::Role => 'By role',
            self::SchoolClass => 'By class',
        };
    }
}
