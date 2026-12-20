<?php

namespace App\Models;

use App\Enums\ArticleStatus;
use App\Enums\HospitalType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'region_id', 'name', 'slug', 'short_name', 'type', 'director_name', 'website_url',
    'address', 'phone', 'email', 'logo_url', 'logo_path', 'notes', 'sort_order', 'is_active',
    'scrape_enabled', 'excerpt_only', 'max_excerpt_chars', 'download_covers', 'last_ingested_at',
])]
class Hospital extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'type' => HospitalType::class,
            'is_active' => 'boolean',
            'scrape_enabled' => 'boolean',
            'excerpt_only' => 'boolean',
            'download_covers' => 'boolean',
            'max_excerpt_chars' => 'integer',
            'sort_order' => 'integer',
            'last_ingested_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<Region, $this> */
    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    /** @return HasMany<Article, $this> */
    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    /** @return HasMany<Article, $this> */
    public function publishedArticles(): HasMany
    {
        return $this->articles()->where('status', ArticleStatus::Published);
    }

    /** @param Builder<Hospital> $query */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    /** @param Builder<Hospital> $query */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('name');
    }

    /** Two-letter initials used when the hospital has no logo, e.g. "RSUD Wangaya" → "W". */
    protected function initials(): Attribute
    {
        return Attribute::get(function (): string {
            $name = preg_replace('/^(RSUD|RSU|RSJ|RS Mata|RS Pratama|RS)\s+/u', '', $this->name);

            return Str::of($name)
                ->explode(' ')
                ->filter()
                ->take(2)
                ->map(fn (string $word) => Str::upper(Str::substr($word, 0, 1)))
                ->implode('');
        });
    }

    /**
     * Logo to display: local copy (logo_path) first, then the URL on the RS site (logo_url).
     * Null means the view falls back to the hospital's initials.
     */
    protected function logoSrc(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->logo_path
            ? Storage::disk('public')->url($this->logo_path)
            : ($this->logo_url ?: null));
    }

    /** Host of website_url without a leading "www.", lower-cased. */
    public function websiteHost(): ?string
    {
        return self::normalizeHost($this->website_url);
    }

    public static function normalizeHost(?string $url): ?string
    {
        $host = $url ? parse_url($url, PHP_URL_HOST) : null;

        if (! is_string($host) || $host === '') {
            return null;
        }

        return preg_replace('/^www\./', '', Str::lower($host));
    }
}
