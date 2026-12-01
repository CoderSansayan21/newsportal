<?php

namespace App\Http\Requests;

use App\Support\YouTubeId;
use Illuminate\Foundation\Http\FormRequest;

class VideoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['youtube' => $this->input('youtube', $this->input('youtube_url', $this->input('youtube_id')))]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'youtube' => ['required', 'string', 'max:300'],
            'article_id' => ['nullable', 'integer', 'exists:articles,id'],
            'is_active' => ['boolean'],
        ];
    }

    public function after(): array
    {
        return [function ($validator): void {
            if ($this->filled('youtube') && ! YouTubeId::parse($this->string('youtube')->toString())) {
                $validator->errors()->add('youtube', 'Enter a valid YouTube URL or video ID.');
            }
        }];
    }
}
