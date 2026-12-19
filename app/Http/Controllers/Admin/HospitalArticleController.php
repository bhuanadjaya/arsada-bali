<?php

namespace App\Http\Controllers\Admin;

use App\Actions\ModerateArticles;
use App\Enums\ArticleSource;
use App\Enums\ArticleStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ModerateArticlesRequest;
use App\Models\Article;
use App\Models\Hospital;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Moderation queue for articles ingested from hospital websites. */
class HospitalArticleController extends Controller
{
    public function index(Request $request): View
    {
        $status = ArticleStatus::tryFrom((string) $request->query('status')) ?? ArticleStatus::Pending;
        $hospital = Hospital::find($request->integer('rs') ?: null);

        $base = Article::fromSource(ArticleSource::Hospital)
            ->when($hospital, fn ($q) => $q->where('hospital_id', $hospital->id));

        return view('admin.hospital-articles.index', [
            'status' => $status,
            'activeHospital' => $hospital,
            'counts' => (clone $base)->toBase()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'articles' => (clone $base)
                ->where('status', $status)
                ->with('hospital')
                ->orderByDesc('ingested_at')
                ->orderByDesc('id')
                ->paginate(25)
                ->withQueryString(),
            'hospitals' => Hospital::ordered()->get(['id', 'name']),
            'activeSources' => Hospital::where('scrape_enabled', true)->count(),
            'hospitalCount' => Hospital::count(),
            'lastIngestedAt' => Hospital::max('last_ingested_at'),
        ]);
    }

    public function show(Article $article): View
    {
        abort_unless($article->isFromHospital(), 404);

        return view('admin.hospital-articles.show', ['article' => $article->load('hospital', 'category')]);
    }

    public function moderate(ModerateArticlesRequest $request, ModerateArticles $moderate): RedirectResponse
    {
        $count = $moderate->handle($request->validated('ids'), $request->validated('action'));

        $verb = match ($request->validated('action')) {
            'publish' => 'diterbitkan',
            'reject' => 'ditolak',
            default => 'dikembalikan ke antrean',
        };

        return back()->with('status', "{$count} berita {$verb}.");
    }

    public function destroy(Article $article): RedirectResponse
    {
        abort_unless($article->isFromHospital(), 404);

        // Soft delete: the source_url_hash stays reserved so the scraper won't re-create it.
        $article->delete();

        return redirect()->route('admin.hospital-articles.index')->with('status', 'Berita dihapus.');
    }
}
