<?php

namespace App\Enums;

enum BoardPosition: string
{
    case Pembina = 'pembina';
    case Ketua = 'ketua';
    case WakilKetua = 'wakil_ketua';
    case Sekretaris = 'sekretaris';
    case Bendahara = 'bendahara';
    case Koordinator = 'koordinator';
    case Anggota = 'anggota';
    case AnggotaLuarBiasa = 'anggota_luar_biasa';

    public function label(): string
    {
        return match ($this) {
            self::Pembina => 'Pembina',
            self::Ketua => 'Ketua',
            self::WakilKetua => 'Wakil Ketua',
            self::Sekretaris => 'Sekretaris',
            self::Bendahara => 'Bendahara',
            self::Koordinator => 'Koordinator',
            self::Anggota => 'Anggota',
            self::AnggotaLuarBiasa => 'Anggota Luar Biasa',
        };
    }
}
