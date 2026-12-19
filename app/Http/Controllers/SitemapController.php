<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Event;
use App\Models\Hospital;
use Illuminate\Http\Request;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Symfony\Component\HttpFoundation\Response;

class SitemapController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $sitemap = Sitemap::create();

        foreach (['home', 'profile', 'board', 'hospitals.index', 'articles.index', 'events.index', 'regulations.index', 'contact'] as $route) {
            $sitemap->add(Url::create(route($route)));
        }

        Hospital::active()->ordered()->each(fn (Hospital $hospital) => $sitemap->add(
            Url::create(route('hospitals.show', $hospital))->setLastModificationDate($hospital->updated_at),
        ));

        Article::published()->latestFirst()->each(fn (Article $article) => $sitemap->add(
            Url::create(route('articles.show', $article))->setLastModificationDate($article->updated_at),
        ));

        Event::query()->each(fn (Event $event) => $sitemap->add(
            Url::create(route('events.show', $event))->setLastModificationDate($event->updated_at),
        ));

        return $sitemap->toResponse($request);
    }
}
