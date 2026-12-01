<?php

namespace App\Http\Middleware;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'appName' => config('app.name'),
            'auth' => [
                'user' => $request->user(),
            ],
            'categories' => Cache::remember(
                'public.categories',
                now()->addMinutes(5),
                fn () => Category::query()->orderBy('name')->get(['id', 'name', 'slug'])->toArray(),
            ),
            // Category management is not implemented yet; the short cache TTL keeps navigation current.
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'newsletter' => fn () => $request->session()->get('newsletter'),
            ],
        ];
    }
}
