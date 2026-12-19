<?php

namespace App\Http\Requests\Admin;

use App\Enums\RegulationType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegulationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:300'],
            'type' => ['required', Rule::enum(RegulationType::class)],
            'number' => ['nullable', 'string', 'max:120'],
            'year' => ['nullable', 'integer', 'min:1945', 'max:'.(now()->year + 1)],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'remove_file' => ['nullable', 'boolean'],
        ];
    }
}
