<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BoardPeriodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50'],
            'decree_number' => ['nullable', 'string', 'max:120'],
            'decree_date' => ['nullable', 'date'],
            'decree_file' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'is_current' => ['nullable', 'boolean'],
        ];
    }
}
