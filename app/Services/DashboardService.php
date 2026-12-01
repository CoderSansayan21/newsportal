<?php

namespace App\Services;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Subscriber;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    public function data(): array
    {
        return Cache::remember('admin.dashboard', now()->addSeconds(30), function (): array {
            $articleStats = Article::query()->selectRaw('COUNT(*) as total, SUM(views) as views')->first();
            $statusCounts = Article::query()->select('status')->selectRaw('COUNT(*) as total')->groupBy('status')->pluck('total', 'status');
            $scheduled = Article::query()->where('status', ArticleStatus::Published->value)->where('published_at', '>', now())->count();

            return [
                'stats' => [
                    'articles' => (int) $articleStats->total,
                    'published' => (int) ($statusCounts[ArticleStatus::Published->value] ?? 0) - $scheduled,
                    'drafts' => (int) ($statusCounts[ArticleStatus::Draft->value] ?? 0),
                    'scheduled' => $scheduled,
                    'views' => (int) ($articleStats->views ?? 0),
                    'pending_comments' => Comment::pending()->count(),
                    'users' => User::count(),
                    'subscribers' => Subscriber::count(),
                    'unread_messages' => ContactMessage::where('is_read', false)->count(),
                ],
                'topArticles' => Article::published()->orderByDesc('views')->limit(5)->get(['id', 'title', 'views']),
                'recentComments' => Comment::with(['user:id,name', 'article:id,title'])->latest()->limit(5)->get(),
                'recentMessages' => ContactMessage::latest()->limit(5)->get(['id', 'name', 'subject', 'is_read', 'created_at']),
            ];
        });
    }
}
