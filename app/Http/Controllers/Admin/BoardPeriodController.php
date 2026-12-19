<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BoardDivisionKind;
use App\Enums\BoardPosition;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BoardPeriodRequest;
use App\Models\BoardPeriod;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class BoardPeriodController extends Controller
{
    public function index(): View
    {
        return view('admin.board.index', [
            'periods' => BoardPeriod::withCount('divisions')->orderByDesc('is_current')->orderByDesc('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.board.period-form', ['period' => new BoardPeriod]);
    }

    public function store(BoardPeriodRequest $request): RedirectResponse
    {
        $period = $this->save($request, new BoardPeriod);

        return redirect()->route('admin.board.periods.edit', $period)->with('status', 'Periode dibuat. Tambahkan bidang dan anggotanya.');
    }

    public function edit(BoardPeriod $period): View
    {
        return view('admin.board.edit', [
            'period' => $period->load('divisions.members'),
            'kinds' => BoardDivisionKind::cases(),
            'positions' => BoardPosition::cases(),
        ]);
    }

    public function update(BoardPeriodRequest $request, BoardPeriod $period): RedirectResponse
    {
        $this->save($request, $period);

        return redirect()->route('admin.board.periods.edit', $period)->with('status', 'Periode disimpan.');
    }

    public function destroy(BoardPeriod $period): RedirectResponse
    {
        if ($period->is_current) {
            return back()->withErrors(['period' => 'Periode yang sedang berjalan tidak dapat dihapus.']);
        }

        PublicUpload::delete($period->decree_file_path);
        $period->delete();

        return redirect()->route('admin.board.periods.index')->with('status', 'Periode dihapus.');
    }

    private function save(BoardPeriodRequest $request, BoardPeriod $period): BoardPeriod
    {
        $period->fill(Arr::except($request->validated(), ['decree_file', 'is_current']));
        $period->decree_file_path = PublicUpload::replace($request->file('decree_file'), $period->decree_file_path, 'board');
        $period->save();

        if ($request->boolean('is_current')) {
            $period->makeCurrent();
        }

        return $period;
    }
}
