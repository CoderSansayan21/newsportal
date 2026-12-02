<?php

namespace App\Http\Requests;

use App\Services\SettingService;
use Illuminate\Foundation\Http\FormRequest;

class SettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $rules = [];

        foreach (array_diff(SettingService::KEYS, ['favicon']) as $key) {
            $rules[$key] = ['nullable', 'string', 'max:1000'];
        }

        foreach (['facebook_url', 'x_url', 'instagram_url', 'youtube_url'] as $key) {
            $rules[$key] = ['nullable', 'url', 'max:1000'];
        }

        $rules['contact_email'] = ['nullable', 'email:rfc', 'max:255'];
        $rules['google_analytics_id'] = ['nullable', 'regex:/^(G-|UA-)[A-Za-z0-9-]+$/', 'max:100'];
        $rules['favicon'] = ['nullable', 'file', 'mimes:png,ico,webp', 'mimetypes:image/png,image/x-icon,image/vnd.microsoft.icon,image/webp', 'max:1024'];
        $rules['remove_favicon'] = ['sometimes', 'boolean'];

        return $rules;
    }
}
