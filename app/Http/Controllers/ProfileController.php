<?php

namespace App\Http\Controllers;

use App\Enums\BoardDivisionKind;
use App\Models\BoardDivision;
use App\Models\BoardPeriod;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View
    {
        $period = $this->currentPeriod();

        return view('pages.profile.show', [
            'period' => $period,
            'divisions' => $this->divisionsOfKind($period, BoardDivisionKind::Division),
            'advisory' => $this->divisionsOfKind($period, BoardDivisionKind::Advisory)->flatMap->members,
        ]);
    }

    public function board(): View
    {
        $period = $this->currentPeriod();

        return view('pages.profile.board', [
            'period' => $period,
            'advisory' => $this->divisionsOfKind($period, BoardDivisionKind::Advisory)->flatMap->members,
            'executive' => $this->divisionsOfKind($period, BoardDivisionKind::Executive)->flatMap->members,
            'divisions' => $this->divisionsOfKind($period, BoardDivisionKind::Division),
            'extraordinary' => $this->divisionsOfKind($period, BoardDivisionKind::Extraordinary)->flatMap->members,
        ]);
    }

    private function currentPeriod(): ?BoardPeriod
    {
        return BoardPeriod::current()->with('divisions.members')->first();
    }

    /** @return Collection<int, BoardDivision> */
    private function divisionsOfKind(?BoardPeriod $period, BoardDivisionKind $kind): Collection
    {
        return $period?->divisions->where('kind', $kind)->values() ?? collect();
    }
}
