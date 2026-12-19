<?php

namespace App\Http\Requests\Admin;

use App\Enums\BoardPosition;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BoardMemberRequest extends FormRequest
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
            'position' => ['required', Rule::enum(BoardPosition::class)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ];
    }
}
