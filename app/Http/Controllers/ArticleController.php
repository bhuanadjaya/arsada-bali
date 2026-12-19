<?php

namespace App\Http\Controllers;

use App\Enums\ArticleSource;
use App\Models\Article;
use App\Models\Category;
use App\Models\Hospital;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $source = match ($request->query('sumber')) {
            'arsada' => ArticleSource::Arsada,
            'rs' => ArticleSource::Hospital,
            default => null,
        };
        $category = Category::where('slug', $request->query('kategori'))->first();
        $hospital = Hospital::active()->where('slug', $request->query('rs'))->first();

        $articles = Article::published()
            ->with(['hospital', 'category'])
            ->when($search !== '', fn ($q) => $q->where('title', 'like', '%'.addcslashes($search, '%_\\').'%'))
            ->when($source, fn ($q) => $q->fromSource($source))
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->when($hospital, fn ($q) => $q->where('hospital_id', $hospital->id))
            ->latestFirst()
            ->paginate(config('arsada.per_page'))
            ->withQueryString();

        return view('pages.articles.index', [
            'articles' => $articles,
            'search' => $search,
            'source' => $request->query('sumber'),
            'activeCategory' => $category,
            'activeHospital' => $hospital,
            'categories' => Category::query()
                ->withCount(['articles' => fn ($q) => $q->published()])
                ->orderBy('id')
                ->get(),
            'hospitals' => Hospital::active()->ordered()->get(['id', 'name', 'slug']),
        ]);
    }

    public function show(Article $article): View
    {
        abort_unless(Article::published()->whereKey($article->id)->exists(), 404);

        $article->load(['hospital.region', 'category', 'author']);

        $related = Article::published()
            ->with(['hospital', 'category'])
            ->whereKeyNot($article->id)
            ->when(
                $article->isFromHospital(),
                fn ($q) => $q->where('hospital_id', $article->hospital_id),
                fn ($q) => $q->fromSource(ArticleSource::Arsada),
            )
            ->latestFirst()
            ->take(2)
            ->get();

        return view('pages.articles.show', [
            'article' => $article,
            'related' => $related,
        ]);
    }
}
