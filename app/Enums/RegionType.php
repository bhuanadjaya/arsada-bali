<?php

namespace App\Enums;

enum RegionType: string
{
    case Province = 'province';
    case Regency = 'regency';
    case City = 'city';

    public function label(): string
    {
        return match ($this) {
            self::Province => 'Provinsi',
            self::Regency => 'Kabupaten',
            self::City => 'Kota',
        };
    }
}
