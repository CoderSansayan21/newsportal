<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GalleryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:200'],
            'image' => [$this->isMethod('post') ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'dimensions:max_width=5000,max_height=5000', 'max:5120'],
            'remove_image' => ['sometimes', 'boolean'],
            'caption' => ['nullable', 'string', 'max:500'],
            'article_id' => ['nullable', 'integer', 'exists:articles,id'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
        ];
    }
}
