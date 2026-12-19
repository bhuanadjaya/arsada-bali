<?php

namespace App\Enums;

enum ArticleSource: string
{
    case Arsada = 'arsada';
    case Hospital = 'hospital';

    public function label(): string
    {
        return match ($this) {
            self::Arsada => 'ARSADA Wilayah Bali',
            self::Hospital => 'RS Anggota',
        };
    }
}
