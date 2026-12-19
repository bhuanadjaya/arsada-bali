<?php

namespace App\Http\Requests\Admin;

use App\Enums\BoardDivisionKind;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BoardDivisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:200'],
            'kind' => ['required', Rule::enum(BoardDivisionKind::class)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
        ];
    }
}
