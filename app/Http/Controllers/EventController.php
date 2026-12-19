<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        return view('pages.events.index', [
            'events' => Event::timeline()->paginate(20),
        ]);
    }

    public function show(Event $event): View
    {
        return view('pages.events.show', ['event' => $event]);
    }
}
