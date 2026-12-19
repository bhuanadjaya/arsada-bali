<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Normalizes article URLs from hospital sites so the same article always maps to the
 * same source_url_hash: lower-case scheme/host, no fragment, no default port,
 * no tracking query parameters (utm_*, fbclid, ...), no trailing slash.
 */
class SourceUrl
{
    public static function normalize(string $url): string
    {
        $parts = parse_url(trim($url));

        if ($parts === false || empty($parts['host'])) {
            return trim($url);
        }

        $scheme = Str::lower($parts['scheme'] ?? 'https');
        $host = Str::lower($parts['host']);
        $port = isset($parts['port']) && ! in_array([$scheme, $parts['port']], [['http', 80], ['https', 443]], true)
            ? ':'.$parts['port']
            : '';

        $path = rtrim($parts['path'] ?? '', '/');

        $query = '';
        if (! empty($parts['query'])) {
            parse_str($parts['query'], $params);
            $tracking = config('arsada.ingest.tracking_params', []);
            $params = array_filter(
                $params,
                fn ($key) => ! Str::startsWith(Str::lower((string) $key), 'utm_') && ! in_array(Str::lower((string) $key), $tracking, true),
                ARRAY_FILTER_USE_KEY,
            );
            ksort($params);
            $query = $params ? '?'.http_build_query($params) : '';
        }

        return "{$scheme}://{$host}{$port}{$path}{$query}";
    }

    public static function hash(string $url): string
    {
        return hash('sha256', self::normalize($url));
    }
}
