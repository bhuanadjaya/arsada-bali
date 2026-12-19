<?php

namespace App\Http\Controllers\Api;

use App\Actions\IngestHospitalArticle;
use App\Exceptions\IngestRejectedException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IngestArticlesRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Throwable;

class IngestArticleController extends Controller
{
    public function __invoke(IngestArticlesRequest $request, IngestHospitalArticle $ingest): JsonResponse
    {
        $summary = ['created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => []];

        foreach ($request->validated('items') as $index => $item) {
            try {
                $summary[$ingest->handle($item)->value]++;
            } catch (IngestRejectedException $e) {
                $summary['errors'][] = ['index' => $index, 'message' => $e->getMessage()];
            } catch (Throwable $e) {
                report($e);
                $summary['errors'][] = ['index' => $index, 'message' => 'Kesalahan internal saat memproses item.'];
            }
        }

        Log::channel('ingest')->info('Ingest batch processed', [
            'user_id' => $request->user()->id,
            'items' => count($request->validated('items')),
            'created' => $summary['created'],
            'updated' => $summary['updated'],
            'skipped' => $summary['skipped'],
            'errors' => $summary['errors'],
        ]);

        return response()->json($summary);
    }
}
