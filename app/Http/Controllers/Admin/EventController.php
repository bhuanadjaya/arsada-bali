<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EventStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EventRequest;
use App\Models\Event;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        return view('admin.events.index', ['events' => Event::timeline()->paginate(25)]);
    }

    public function create(): View
    {
        return view('admin.events.form', ['event' => new Event(['status' => EventStatus::Upcoming]), 'statuses' => EventStatus::cases()]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $event = new Event;
        $this->save($request, $event);

        return redirect()->route('admin.events.index')->with('status', 'Kegiatan disimpan.');
    }

    public function edit(Event $event): View
    {
        return view('admin.events.form', ['event' => $event, 'statuses' => EventStatus::cases()]);
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $this->save($request, $event);

        return redirect()->route('admin.events.index')->with('status', 'Perubahan disimpan.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        PublicUpload::delete($event->cover_image_path);
        $event->delete();

        return redirect()->route('admin.events.index')->with('status', 'Kegiatan dihapus.');
    }

    private function save(EventRequest $request, Event $event): void
    {
        $event->fill(Arr::except($request->validated(), ['cover', 'remove_cover']));
        $event->cover_image_path = PublicUpload::replace($request->file('cover'), $event->cover_image_path, 'events', $request->boolean('remove_cover'));

        if (! $event->exists) {
            $base = Str::slug($event->title) ?: 'kegiatan';
            $slug = $base;
            while (Event::where('slug', $slug)->exists()) {
                $slug = $base.'-'.Str::lower(Str::random(4));
            }
            $event->slug = $slug;
        }

        $event->save();
    }
}
