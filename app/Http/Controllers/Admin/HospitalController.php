<?php

namespace App\Http\Controllers\Admin;

use App\Enums\HospitalType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HospitalRequest;
use App\Models\Hospital;
use App\Models\Region;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Rumah sakit & pengaturan sumber berita. */
class HospitalController extends Controller
{
    public function index(): View
    {
        return view('admin.hospitals.index', [
            'hospitals' => Hospital::ordered()->with('region')->withCount('articles')->get(),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Hospital([
            'is_active' => true,
            'excerpt_only' => true,
            'max_excerpt_chars' => 400,
            'sort_order' => (Hospital::max('sort_order') ?? 0) + 1,
        ]));
    }

    public function store(HospitalRequest $request): RedirectResponse
    {
        $hospital = new Hospital;
        $this->save($request, $hospital);

        return redirect()->route('admin.hospitals.edit', $hospital)->with('status', 'Rumah sakit ditambahkan.');
    }

    public function edit(Hospital $hospital): View
    {
        return $this->form($hospital);
    }

    public function update(HospitalRequest $request, Hospital $hospital): RedirectResponse
    {
        $this->save($request, $hospital);

        return redirect()->route('admin.hospitals.edit', $hospital)->with('status', 'Perubahan disimpan.');
    }

    private function form(Hospital $hospital): View
    {
        return view('admin.hospitals.form', [
            'hospital' => $hospital,
            'regions' => Region::orderBy('id')->get(),
            'types' => HospitalType::cases(),
        ]);
    }

    private function save(HospitalRequest $request, Hospital $hospital): void
    {
        $data = $request->validated();

        $hospital->fill(Arr::except($data, ['logo', 'slug']));
        $hospital->slug = ($data['slug'] ?? null) ?: ($hospital->slug ?? Str::slug($data['name']));
        $hospital->logo_path = PublicUpload::replace($request->file('logo'), $hospital->logo_path, 'hospitals/logos', $request->boolean('remove_logo'));
        $hospital->save();
    }
}
