<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @php
            $siteName = config('app.name');
            try {
                $siteName = app(\App\Services\SettingService::class)->site()['name'] ?: $siteName;
            } catch (\Throwable) {
            }
        @endphp
        <title>{{ $title }} | {{ $siteName }}</title>
    </head>
    <body style="margin:0;background:#f9fafb;color:#111827;font-family:ui-sans-serif,system-ui,sans-serif">
        <main style="display:grid;min-height:100vh;place-items:center;padding:1.5rem;text-align:center">
            <div>
                <p style="font-size:4rem;font-weight:800;line-height:1;margin:0 0 1rem">{{ $status }}</p>
                <h1 style="font-size:1.5rem;margin:0 0 .75rem">{{ $title }}</h1>
                <p style="color:#4b5563;margin:0 0 1.5rem">{{ $message }}</p>
                <a href="{{ url('/') }}" style="display:inline-block;background:#4338ca;color:#fff;padding:.75rem 1rem;text-decoration:none;border-radius:.375rem">Return home</a>
            </div>
        </main>
    </body>
</html>
