<?php

namespace App\Enums;

enum ArticleStatus: string
{
    case Pending = 'pending';
    case Published = 'published';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu',
            self::Published => 'Terbit',
            self::Rejected => 'Ditolak',
        };
    }

    /** Tailwind classes for the status pill in the admin panel. */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-100 text-amber-900',
            self::Published => 'bg-hijau-50 text-hijau-800',
            self::Rejected => 'bg-merah-50 text-merah-700',
        };
    }
}
