<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200', 'alpha_dash'],
            'content' => ['required', 'string', 'max:50000'],
            'is_published' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(collect(['title', 'slug', 'content'])->mapWithKeys(fn (string $key) => [$key => is_string($this->input($key)) ? trim($this->input($key)) : $this->input($key)])->all());
    }
}
