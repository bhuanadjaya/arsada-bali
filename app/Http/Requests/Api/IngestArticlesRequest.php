<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validates the batch envelope only. Each item is validated separately by
 * IngestHospitalArticle so one bad item does not reject the whole batch.
 */
class IngestArticlesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->tokenCan('articles:ingest') ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1', 'max:'.config('arsada.ingest.max_items')],
            'items.*' => ['array'],
        ];
    }
}
