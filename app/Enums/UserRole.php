<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Editor = 'editor';
    case Scraper = 'scraper';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Editor => 'Editor',
            self::Scraper => 'Scraper (API)',
        };
    }

    public function canAccessPanel(): bool
    {
        return $this !== self::Scraper;
    }
}
