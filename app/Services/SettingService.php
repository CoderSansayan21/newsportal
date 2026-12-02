<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SettingService
{
    public const KEYS = [
        'site_name', 'site_tagline', 'site_description', 'contact_email', 'contact_phone',
        'contact_address', 'facebook_url', 'x_url', 'instagram_url', 'youtube_url',
        'google_analytics_id', 'recaptcha_site_key', 'footer_text', 'favicon',
    ];

    private const CACHE_KEY = 'site.settings';

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    /** @return array<string, string|null> */
    public function all(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, fn () => Setting::query()->pluck('value', 'key')->all());
    }

    /** @param array<string, mixed> $values */
    public function setMany(array $values): void
    {
        $unknown = array_diff(array_keys($values), self::KEYS);

        if ($unknown !== []) {
            throw new InvalidArgumentException('Unknown setting key: '.implode(', ', $unknown));
        }

        DB::transaction(function () use ($values): void {
            foreach ($values as $key => $value) {
                Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            }
        });

        Cache::forget(self::CACHE_KEY);
    }

    public function set(string $key, mixed $value): void
    {
        $this->setMany([$key => $value]);
    }

    /** @return array<string, mixed> */
    public function site(): array
    {
        $get = fn (string $key, mixed $default = null) => $this->get($key, $default);

        return [
            'name' => trim((string) $get('site_name')) ?: config('app.name'),
            'tagline' => $get('site_tagline', ''),
            'description' => $get('site_description', ''),
            'contact' => [
                'email' => $get('contact_email', ''),
                'phone' => $get('contact_phone', ''),
                'address' => $get('contact_address', ''),
            ],
            'social' => [
                'facebook' => $get('facebook_url', ''),
                'x' => $get('x_url', ''),
                'instagram' => $get('instagram_url', ''),
                'youtube' => $get('youtube_url', ''),
            ],
            'analytics_id' => $get('google_analytics_id', ''),
            'recaptcha_site_key' => $get('recaptcha_site_key', '') ?: config('services.recaptcha.site_key'),
            'footer_text' => $get('footer_text', ''),
            'favicon' => $get('favicon') ? ImageService::url($get('favicon')) : null,
        ];
    }
}
