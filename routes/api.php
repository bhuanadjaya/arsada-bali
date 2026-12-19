<?php

use App\Http\Controllers\Api\IngestArticleController;
use Illuminate\Support\Facades\Route;

Route::post('ingest/articles', IngestArticleController::class)
    ->middleware(['auth:sanctum', 'abilities:articles:ingest', 'throttle:ingest'])
    ->name('api.ingest.articles');
