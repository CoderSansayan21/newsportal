<?php

namespace App\Http\Middleware;

use App\Enums\CommentStatus;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Services\PageService;
use App\Services\SeoService;
use App\Services\SettingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function __construct(private SettingService $settings, private PageService $pages, private SeoService $seo) {}

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user = $request->user();
        $isAuthenticatedArea = $request->is('profile') || $request->is('admin', 'admin/*');
        $authUser = $user ? [
            'name' => $user->name,
            ...($isAuthenticatedArea ? [
                'id' => $user->id,
                'is_admin' => $user->isAdmin(),
            ] : []),
            ...($request->is('profile') ? [
                'email' => $user->email,
                'email_verified_at' => $user->email_verified_at,
            ] : []),
        ] : null;

        return [
            ...parent::share($request),
            'seo' => fn () => $this->seo->default($request),
            'site' => $this->settings->site(),
            'appName' => $this->settings->site()['name'],
            'auth' => [
                'user' => $authUser,
            ],
            'categories' => Cache::remember(
                'public.categories',
                now()->addMinutes(5),
                fn () => Category::query()->active()->orderBy('name')->get(['id', 'name', 'slug'])->toArray(),
            ),
            'pages' => $this->pages->published(),
            'unreadMessages' => fn () => $request->user()?->isAdmin()
                ? ContactMessage::where('is_read', false)->count()
                : 0,
            'pendingComments' => fn () => $request->user()?->isAdmin()
                ? Comment::where('status', CommentStatus::Pending->value)->count()
                : 0,
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'newsletter' => fn () => $request->session()->get('newsletter'),
                'error' => fn () => $request->session()->get('error'),
            ],
        ];
    }
}
