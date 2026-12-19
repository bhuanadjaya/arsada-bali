<?php

namespace App\Http\Controllers;

use App\Enums\RegulationType;
use App\Models\Regulation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RegulationController extends Controller
{
    public function index(Request $request): View
    {
        $type = RegulationType::fromSlug($request->query('jenis'));

        return view('pages.regulations.index', [
            'types' => RegulationType::cases(),
            'activeType' => $type,
            'regulations' => Regulation::query()
                ->when($type, fn ($q) => $q->where('type', $type))
                ->orderByDesc('year')
                ->orderBy('title')
                ->paginate(25)
                ->withQueryString(),
        ]);
    }

    public function download(Regulation $regulation): StreamedResponse
    {
        abort_unless($regulation->file_path && Storage::disk('public')->exists($regulation->file_path), 404);

        return Storage::disk('public')->download(
            $regulation->file_path,
            Str::slug(Str::limit($regulation->title, 120, '')).'.pdf',
        );
    }
}
