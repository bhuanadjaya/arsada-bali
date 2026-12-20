<?php

namespace App\Http\Requests\Admin;

use App\Enums\HospitalType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HospitalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'scrape_enabled' => $this->boolean('scrape_enabled'),
            'excerpt_only' => $this->boolean('excerpt_only'),
            'download_covers' => $this->boolean('download_covers'),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200', 'alpha_dash', Rule::unique('hospitals', 'slug')->ignore($this->route('hospital'))],
            'short_name' => ['nullable', 'string', 'max:100'],
            'region_id' => ['required', 'integer', Rule::exists('regions', 'id')],
            'type' => ['required', Rule::enum(HospitalType::class)],
            'director_name' => ['nullable', 'string', 'max:200'],
            'website_url' => ['nullable', 'string', 'max:255', 'url:http,https', Rule::requiredIf($this->boolean('scrape_enabled'))],
            'address' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'logo_url' => ['nullable', 'string', 'max:2048', 'url:http,https'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['boolean'],
            'scrape_enabled' => ['boolean'],
            'excerpt_only' => ['boolean'],
            'max_excerpt_chars' => ['required', 'integer', 'min:100', 'max:5000'],
            'download_covers' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['website_url.required' => 'URL situs wajib diisi bila pengambilan berita diaktifkan.'];
    }
}
