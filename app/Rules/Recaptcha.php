<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Http;

class Recaptcha implements Rule
{
    private string $message = 'Could not verify you are human, try again.';

    public static function enabled(): bool
    {
        return (bool) config('services.recaptcha.enabled');
    }

    public function passes($attribute, $value): bool
    {
        if (! self::enabled()) {
            return true;
        }

        if (! is_string($value) || $value === '') {
            return false;
        }

        try {
            $response = Http::asForm()->timeout(5)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret'),
                'response' => $value,
                'remoteip' => request()->ip(),
            ]);

            return $response->successful() && $response->json('success') === true;
        } catch (\Throwable) {
            return false;
        }
    }

    public function message(): string
    {
        return $this->message;
    }
}
