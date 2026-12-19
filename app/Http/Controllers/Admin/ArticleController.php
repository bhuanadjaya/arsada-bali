<?php

namespace App\Http\Controllers\Admin;

use App\Actions\SaveArsadaArticle;
use App\Enums\ArticleSource;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Berita ARSADA (internal articles). */
class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        return view('admin.articles.index', [
            'search' => $search,
            'articles' => Article::fromSource(ArticleSource::Arsada)
                ->with(['category', 'author'])
                ->when($search !== '', fn ($q) => $q->where('title', 'like', '%'.addcslashes($search, '%_\\').'%'))
                ->latest()
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.form', [
            'article' => new Article(['category_id' => Category::where('slug', Category::ARSADA)->value('id')]),
            'categories' => $this->categories(),
        ]);
    }

    public function store(ArticleRequest $request, SaveArsadaArticle $save): RedirectResponse
    {
        $article = $save->handle($request->validated(), $request->user());

        return redirect()->route('admin.articles.edit', $article)->with('status', 'Berita disimpan.');
    }

    public function edit(Article $article): View
    {
        abort_if($article->isFromHospital(), 404);

        return view('admin.articles.form', [
            'article' => $article,
            'categories' => $this->categories(),
        ]);
    }

    public function update(ArticleRequest $request, Article $article, SaveArsadaArticle $save): RedirectResponse
    {
        abort_if($article->isFromHospital(), 404);

        $save->handle($request->validated(), $request->user(), $article);

        return redirect()->route('admin.articles.edit', $article)->with('status', 'Perubahan disimpan.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        abort_if($article->isFromHospital(), 404);

        $article->delete();

        return redirect()->route('admin.articles.index')->with('status', 'Berita dihapus.');
    }

    private function categories()
    {
        return Category::where('slug', '!=', Category::HOSPITAL)->orderBy('id')->get();
    }
}
