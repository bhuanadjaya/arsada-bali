<?php

namespace App\Actions;

use App\Enums\ArticleSource;
use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\User;
use App\Support\HtmlSanitizer;
use App\Support\PublicUpload;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;

/** Creates or updates an article written by ARSADA Bali admins/editors. */
class SaveArsadaArticle
{
    /**
     * @param  array<string, mixed>  $data  validated ArticleRequest data
     */
    public function handle(array $data, User $author, ?Article $article = null): Article
    {
        $article ??= new Article([
            'source' => ArticleSource::Arsada,
            'author_id' => $author->id,
        ]);

        $status = ArticleStatus::from($data['status']);
        $publishedAt = match (true) {
            $status !== ArticleStatus::Published => null,
            filled($data['published_at'] ?? null) => Carbon::parse($data['published_at']),
            default => $article->published_at ?? now(),
        };

        $cover = $data['cover'] ?? null;

        $article->fill([
            'title' => $data['title'],
            'category_id' => $data['category_id'],
            'excerpt' => $data['excerpt'] ?? null,
            'body' => HtmlSanitizer::editor($data['body'] ?? null) ?: null,
            'status' => $status,
            'published_at' => $publishedAt,
            'cover_image_path' => PublicUpload::replace(
                $cover instanceof UploadedFile ? $cover : null,
                $article->cover_image_path,
                'articles/covers',
                (bool) ($data['remove_cover'] ?? false),
            ),
        ]);

        if (! $article->exists || ($article->isDirty('title') && $article->status !== ArticleStatus::Published)) {
            // Keep URLs stable once published; refresh the slug only for drafts.
            $article->slug = Article::uniqueSlug($article->title, $article->id);
        }

        $article->save();

        return $article;
    }
}
