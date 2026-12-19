<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ArticleSource;
use App\Enums\ArticleStatus;
use App\Enums\EventStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\Hospital;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'pendingHospitalArticles' => Article::fromSource(ArticleSource::Hospital)->where('status', ArticleStatus::Pending)->count(),
            'publishedArticles' => Article::published()->count(),
            'unreadMessages' => ContactMessage::whereNull('read_at')->count(),
            'upcomingEvents' => Event::where('status', EventStatus::Upcoming)->count(),
            'activeSources' => Hospital::where('scrape_enabled', true)->count(),
            'hospitalCount' => Hospital::count(),
            'lastIngestedAt' => Hospital::max('last_ingested_at'),
            'latestPending' => Article::fromSource(ArticleSource::Hospital)
                ->where('status', ArticleStatus::Pending)
                ->with('hospital')
                ->latest('ingested_at')
                ->take(5)
                ->get(),
        ]);
    }
}
