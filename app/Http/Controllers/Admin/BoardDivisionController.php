<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BoardDivisionRequest;
use App\Models\BoardDivision;
use App\Models\BoardPeriod;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;

class BoardDivisionController extends Controller
{
    public function store(BoardDivisionRequest $request, BoardPeriod $period): RedirectResponse
    {
        $period->divisions()->create($request->validated());

        return redirect()->route('admin.board.periods.edit', $period)->with('status', 'Bidang ditambahkan.');
    }

    public function update(BoardDivisionRequest $request, BoardDivision $division): RedirectResponse
    {
        $division->update($request->validated());

        return redirect()->route('admin.board.periods.edit', $division->board_period_id)->with('status', 'Bidang disimpan.');
    }

    public function destroy(BoardDivision $division): RedirectResponse
    {
        $periodId = $division->board_period_id;
        $division->members->each(fn ($member) => PublicUpload::delete($member->photo_path));
        $division->delete();

        return redirect()->route('admin.board.periods.edit', $periodId)->with('status', 'Bidang dihapus.');
    }
}
