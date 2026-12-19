<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BoardPosition;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BoardMemberRequest;
use App\Models\BoardDivision;
use App\Models\BoardMember;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class BoardMemberController extends Controller
{
    public function store(BoardMemberRequest $request, BoardDivision $division): RedirectResponse
    {
        $member = new BoardMember(['board_division_id' => $division->id]);
        $this->save($request, $member);

        return redirect()->route('admin.board.periods.edit', $division->board_period_id)->with('status', 'Anggota ditambahkan.');
    }

    public function edit(BoardMember $member): View
    {
        return view('admin.board.member-form', [
            'member' => $member->load('division.period'),
            'positions' => BoardPosition::cases(),
        ]);
    }

    public function update(BoardMemberRequest $request, BoardMember $member): RedirectResponse
    {
        $this->save($request, $member);

        return redirect()->route('admin.board.periods.edit', $member->division->board_period_id)->with('status', 'Anggota disimpan.');
    }

    public function destroy(BoardMember $member): RedirectResponse
    {
        $periodId = $member->division->board_period_id;
        PublicUpload::delete($member->photo_path);
        $member->delete();

        return redirect()->route('admin.board.periods.edit', $periodId)->with('status', 'Anggota dihapus.');
    }

    private function save(BoardMemberRequest $request, BoardMember $member): void
    {
        $member->fill(Arr::except($request->validated(), ['photo', 'remove_photo']));
        $member->photo_path = PublicUpload::replace($request->file('photo'), $member->photo_path, 'board/photos', $request->boolean('remove_photo'));
        $member->save();
    }
}
