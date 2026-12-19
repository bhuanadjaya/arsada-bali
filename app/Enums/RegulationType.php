<?php

namespace App\Enums;

enum RegulationType: string
{
    case Uu = 'UU';
    case Pp = 'PP';
    case Perpres = 'Perpres';
    case Permenkes = 'Permenkes';
    case Permendagri = 'Permendagri';
    case PergubPerda = 'Pergub/Perda';
    case DokumenArsada = 'Dokumen ARSADA';
    case Lainnya = 'Lainnya';

    public function label(): string
    {
        return match ($this) {
            self::Uu => 'Undang-Undang',
            self::Pp => 'Peraturan Pemerintah',
            self::Perpres => 'Peraturan Presiden',
            self::Permenkes => 'Permenkes',
            self::Permendagri => 'Permendagri',
            self::PergubPerda => 'Pergub / Perda Bali',
            self::DokumenArsada => 'Dokumen ARSADA',
            self::Lainnya => 'Lainnya',
        };
    }

    /** URL-friendly key for the public filter (?jenis=...). */
    public function slug(): string
    {
        return str($this->value)->slug()->toString();
    }

    public static function fromSlug(?string $slug): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->slug() === $slug) {
                return $case;
            }
        }

        return null;
    }
}
