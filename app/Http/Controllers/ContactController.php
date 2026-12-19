<?php

namespace App\Http\Controllers;

use App\Enums\BoardPosition;
use App\Http\Requests\ContactMessageRequest;
use App\Models\BoardMember;
use App\Models\BoardPeriod;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        $period = BoardPeriod::current()->first();

        return view('pages.contact', [
            'secretariatCoordinator' => $period
                ? BoardMember::query()
                    ->where('position', BoardPosition::Koordinator)
                    ->whereHas('division', fn ($q) => $q->where('board_period_id', $period->id)->where('name', 'Kesekretariatan'))
                    ->first()
                : null,
        ]);
    }

    public function store(ContactMessageRequest $request): RedirectResponse
    {
        // Honeypot: bots fill the hidden "website" field. Pretend success, store nothing.
        if (! $request->isSpam()) {
            ContactMessage::create($request->safe()->only(['name', 'email', 'institution', 'message']));
        }

        return redirect()->route('contact')
            ->with('status', 'Terima kasih, pesan Anda sudah terkirim ke sekretariat.');
    }
}
