<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HospitalController extends Controller
{
    public function index(Request $request): View
    {
        $regions = Region::query()->whereHas('hospitals', fn ($q) => $q->active())->orderBy('id')->get();
        $region = $regions->firstWhere('slug', $request->query('wilayah'));

        return view('pages.hospitals.index', [
            'regions' => $regions,
            'activeRegion' => $region,
            'hospitals' => Hospital::active()
                ->ordered()
                ->with('region')
                ->when($region, fn ($q) => $q->where('region_id', $region->id))
                ->get(),
        ]);
    }

    public function show(Hospital $hospital): View
    {
        abort_unless($hospital->is_active, 404);

        $hospital->load('region');

        return view('pages.hospitals.show', [
            'hospital' => $hospital,
            'articles' => $hospital->articles()
                ->published()
                ->with(['hospital', 'category'])
                ->latestFirst()
                ->paginate(config('arsada.per_page')),
        ]);
    }
}
