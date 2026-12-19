<?php

namespace App\Actions;

use App\Enums\ArticleSource;
use App\Enums\ArticleStatus;
use App\Models\Article;

/** Bulk publish / reject / reset hospital articles from the moderation queue. */
class ModerateArticles
{
    /**
     * @param  array<int, int>  $ids
     * @return int number of articles changed
     */
    public function handle(array $ids, string $action): int
    {
        $status = match ($action) {
            'publish' => ArticleStatus::Published,
            'reject' => ArticleStatus::Rejected,
            default => ArticleStatus::Pending,
        };

        $articles = Article::query()
            ->whereKey($ids)
            ->where('source', ArticleSource::Hospital)
            ->get();

        foreach ($articles as $article) {
            $article->status = $status;
            $article->published_at = $status === ArticleStatus::Published
                ? ($article->published_at ?? now())
                : null;
            $article->save();
        }

        return $articles->count();
    }
}
