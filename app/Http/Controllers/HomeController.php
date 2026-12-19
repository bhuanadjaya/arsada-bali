<?php

namespace App\Http\Controllers;

use App\Enums\ArticleSource;
use App\Enums\BoardDivisionKind;
use App\Enums\BoardPosition;
use App\Models\Article;
use App\Models\BoardMember;
use App\Models\BoardPeriod;
use App\Models\Event;
use App\Models\Hospital;
use App\Models\Region;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $period = BoardPeriod::current()->first();

        $latest = fn (?ArticleSource $source) => Article::published()
            ->with(['hospital', 'category'])
            ->when($source, fn ($q) => $q->fromSource($source))
            ->latestFirst()
            ->take(3)
            ->get();

        return view('pages.home', [
            'period' => $period,
            'stats' => [
                'hospitals' => Hospital::active()->count(),
                'regions' => Region::count(),
                'divisions' => $period?->divisions()->where('kind', BoardDivisionKind::Division)->count() ?? 0,
            ],
            'news' => [
                'semua' => $latest(null),
                'arsada' => $latest(ArticleSource::Arsada),
                'rs' => $latest(ArticleSource::Hospital),
            ],
            'chair' => $period
                ? BoardMember::query()
                    ->where('position', BoardPosition::Ketua)
                    ->whereHas('division', fn ($q) => $q->where('board_period_id', $period->id))
                    ->first()
                : null,
            'events' => Event::timeline()->take(3)->get(),
            'hospitals' => Hospital::active()->ordered()->with('region')->take(8)->get(),
            'hospitalCount' => Hospital::active()->count(),
        ]);
    }
}
