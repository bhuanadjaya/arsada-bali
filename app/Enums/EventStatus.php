<?php

namespace App\Enums;

enum EventStatus: string
{
    case Upcoming = 'upcoming';
    case Done = 'done';

    public function label(): string
    {
        return match ($this) {
            self::Upcoming => 'Akan datang',
            self::Done => 'Selesai',
        };
    }
}
