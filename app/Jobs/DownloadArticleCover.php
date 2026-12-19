<?php

namespace App\Jobs;

use App\Models\Article;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Copies an ingested article's cover image (cover_image_url) to the public disk.
 * Only queued for hospitals where the admin enabled "download_covers".
 */
class DownloadArticleCover implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 60;

    private const EXTENSIONS = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    public function __construct(public Article $article) {}

    public function handle(): void
    {
        $url = $this->article->cover_image_url;

        if (! $url || ! $this->isPublicHttpUrl($url)) {
            return;
        }

        $response = Http::timeout(20)
            ->withOptions(['allow_redirects' => false])
            ->withUserAgent('ARSADA-Bali-CoverFetcher/1.0')
            ->get($url);

        if (! $response->successful()) {
            Log::channel('ingest')->warning('Cover download failed', ['article_id' => $this->article->id, 'status' => $response->status()]);

            return;
        }

        $mime = strtolower(trim(explode(';', (string) $response->header('Content-Type'))[0]));
        $body = $response->body();

        if (! isset(self::EXTENSIONS[$mime]) || strlen($body) > config('arsada.ingest.max_cover_bytes')) {
            Log::channel('ingest')->warning('Cover rejected', ['article_id' => $this->article->id, 'mime' => $mime, 'bytes' => strlen($body)]);

            return;
        }

        $path = sprintf('articles/covers/%d-%s.%s', $this->article->id, substr(sha1($url), 0, 10), self::EXTENSIONS[$mime]);
        $old = $this->article->cover_image_path;

        Storage::disk('public')->put($path, $body);
        $this->article->forceFill(['cover_image_path' => $path])->saveQuietly();

        if ($old && $old !== $path) {
            Storage::disk('public')->delete($old);
        }
    }

    /** Guard against SSRF: only http(s) URLs whose host resolves to a public IP. */
    private function isPublicHttpUrl(string $url): bool
    {
        $scheme = parse_url($url, PHP_URL_SCHEME);
        $host = parse_url($url, PHP_URL_HOST);

        if (! in_array($scheme, ['http', 'https'], true) || ! is_string($host)) {
            return false;
        }

        $ip = filter_var($host, FILTER_VALIDATE_IP) ? $host : gethostbyname($host);

        return (bool) filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE);
    }
}
