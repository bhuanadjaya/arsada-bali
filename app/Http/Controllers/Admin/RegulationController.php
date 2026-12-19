<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RegulationType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RegulationRequest;
use App\Models\Regulation;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\View\View;

class RegulationController extends Controller
{
    public function index(): View
    {
        return view('admin.regulations.index', [
            'regulations' => Regulation::orderByDesc('year')->orderBy('title')->paginate(25),
        ]);
    }

    public function create(): View
    {
        return view('admin.regulations.form', ['regulation' => new Regulation, 'types' => RegulationType::cases()]);
    }

    public function store(RegulationRequest $request): RedirectResponse
    {
        $this->save($request, new Regulation);

        return redirect()->route('admin.regulations.index')->with('status', 'Dokumen disimpan.');
    }

    public function edit(Regulation $regulation): View
    {
        return view('admin.regulations.form', ['regulation' => $regulation, 'types' => RegulationType::cases()]);
    }

    public function update(RegulationRequest $request, Regulation $regulation): RedirectResponse
    {
        $this->save($request, $regulation);

        return redirect()->route('admin.regulations.index')->with('status', 'Perubahan disimpan.');
    }

    public function destroy(Regulation $regulation): RedirectResponse
    {
        PublicUpload::delete($regulation->file_path);
        $regulation->delete();

        return redirect()->route('admin.regulations.index')->with('status', 'Dokumen dihapus.');
    }

    private function save(RegulationRequest $request, Regulation $regulation): void
    {
        $regulation->fill(Arr::except($request->validated(), ['file', 'remove_file']));
        $regulation->file_path = PublicUpload::replace($request->file('file'), $regulation->file_path, 'regulations', $request->boolean('remove_file'));
        $regulation->save();
    }
}
