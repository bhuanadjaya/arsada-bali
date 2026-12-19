<?php

namespace App\Enums;

enum BoardDivisionKind: string
{
    case Advisory = 'advisory';
    case Executive = 'executive';
    case Division = 'division';
    case Extraordinary = 'extraordinary';

    public function label(): string
    {
        return match ($this) {
            self::Advisory => 'Dewan Pembina',
            self::Executive => 'Pengurus Harian',
            self::Division => 'Bidang',
            self::Extraordinary => 'Anggota Luar Biasa',
        };
    }
}
