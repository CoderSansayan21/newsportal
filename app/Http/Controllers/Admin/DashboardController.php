<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ArticleStatus;
use App\Enums\CommentStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Subscriber;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'articles' => Article::count(),
                'published' => Article::published()->count(),
                'drafts' => Article::where('status', ArticleStatus::Draft->value)->count(),
                'pending_comments' => Comment::where('status', CommentStatus::Pending->value)->count(),
                'users' => User::count(),
                'subscribers' => Subscriber::count(),
                'unread_messages' => ContactMessage::where('is_read', false)->count(),
            ],
            'topArticles' => Article::published()->orderByDesc('views')->limit(5)->get(['id', 'title', 'views']),
            'recentComments' => Comment::with(['user:id,name', 'article:id,title'])->latest()->limit(5)->get(),
        ]);
    }
}
