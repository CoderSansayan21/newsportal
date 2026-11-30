<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TrendingService
{
    private const CACHE_TTL = 180;

    public function trending(int $limit = 5, int $days = 7): array
    {
        if ($limit < 1 || $days < 1) {
            return [];
        }

        return Cache::remember(
            'articles.trending.'.$limit.'.'.$days,
            self::CACHE_TTL,
            function () use ($limit, $days): array {
                $today = now()->toDateString();
                $from = now()->subDays($days - 1)->toDateString();

                $dailyViews = DB::table('article_daily_views')
                    ->select('article_id')
                    ->selectRaw('SUM(article_daily_views.count) as period_views')
                    ->whereBetween('date', [$from, $today])
                    ->groupBy('article_id');

                return Article::query()
                    ->published()
                    ->joinSub($dailyViews, 'daily_views', 'daily_views.article_id', '=', 'articles.id')
                    ->with([
                        'category:id,name,slug',
                        'author:id,name',
                    ])
                    ->select([
                        'articles.id',
                        'articles.category_id',
                        'articles.author_id',
                        'articles.title',
                        'articles.slug',
                        'articles.excerpt',
                        'articles.image',
                        'articles.published_at',
                        'articles.views',
                    ])
                    ->selectRaw('daily_views.period_views')
                    ->orderByDesc('daily_views.period_views')
                    ->latest('articles.published_at')
                    ->latest('articles.id')
                    ->limit($limit)
                    ->get()
                    ->map(fn (Article $article) => $this->article($article))
                    ->values()
                    ->all();
            },
        );
    }

    public function popular(int $limit = 5): array
    {
        if ($limit < 1) {
            return [];
        }

        return Cache::remember(
            'articles.popular.'.$limit,
            self::CACHE_TTL,
            fn (): array => Article::query()
                ->published()
                ->with([
                    'category:id,name,slug',
                    'author:id,name',
                ])
                ->select([
                    'id',
                    'category_id',
                    'author_id',
                    'title',
                    'slug',
                    'excerpt',
                    'image',
                    'published_at',
                    'views',
                ])
                ->orderByDesc('views')
                ->latest('published_at')
                ->latest('id')
                ->limit($limit)
                ->get()
                ->map(fn (Article $article) => $this->article($article))
                ->values()
                ->all(),
        );
    }

    public function recordView(Article $article): void
    {
        $articleId = $article->getKey();
        $session = session();
        $viewedArticles = $session->get('viewed_articles', []);

        if (in_array($articleId, $viewedArticles, true)) {
            return;
        }

        if (! Article::query()->published()->whereKey($articleId)->exists()) {
            return;
        }

        DB::transaction(function () use ($articleId): void {
            DB::table('article_daily_views')->upsert(
                [[
                    'article_id' => $articleId,
                    'date' => now()->toDateString(),
                    'count' => 1,
                ]],
                ['article_id', 'date'],
                ['count' => DB::raw('count + 1')],
            );

            Article::query()->whereKey($articleId)->increment('views');
        });

        $session->put('viewed_articles', [...$viewedArticles, $articleId]);
    }

    /**
     * @return array<string, mixed>
     */
    private function article(Article $article): array
    {
        return [
            'id' => $article->id,
            'title' => $article->title,
            'slug' => $article->slug,
            'excerpt' => $article->excerpt,
            'thumb_url' => $article->thumb_url,
            'image_url' => null,
            'category' => [
                'name' => $article->category->name,
                'slug' => $article->category->slug,
            ],
            'author' => $article->author->name,
            'published_at' => $article->published_at?->toIso8601String(),
            'views' => $article->views,
        ];
    }
}
