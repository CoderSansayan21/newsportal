<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuthorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['name' => trim((string) $this->name), 'bio' => $this->bio === null ? null : trim($this->bio)]);
    }

    public function rules(): array
    {
        return ['name' => ['required', 'string', 'max:150'], 'bio' => ['nullable', 'string', 'max:5000'], 'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'dimensions:max_width=5000,max_height=5000', 'max:5120'], 'remove_photo' => ['sometimes', 'boolean']];
    }
}
