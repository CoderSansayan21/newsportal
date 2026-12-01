<?php

namespace App\Services;

use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class FavouriteService
{
    public function __construct(private ArticleCardMapper $cards) {}

    public function toggle(Article $article, User $user): bool
    {
        return DB::transaction(function () use ($article, $user): bool {
            $article = Article::query()->whereKey($article->id)->lockForUpdate()->firstOrFail();
            $existing = DB::table('favourites')
                ->where('user_id', $user->id)
                ->where('article_id', $article->id)
                ->first();

            if ($existing) {
                DB::table('favourites')->where('user_id', $user->id)->where('article_id', $article->id)->delete();

                return false;
            }

            DB::table('favourites')->insertOrIgnore([
                'user_id' => $user->id,
                'article_id' => $article->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return true;
        });
    }

    /** @return array{articles: array{data: array<int, array<string, mixed>>, links: array<int, array<string, mixed>>}} */
    public function list(User $user): array
    {
        $paginator = Article::query()
            ->published()
            ->whereHas('favouritedBy', fn ($query) => $query->whereKey($user->id))
            ->with(['category:id,name,slug', 'author:id,name'])
            ->select('articles.id', 'category_id', 'author_id', 'title', 'slug', 'excerpt', 'image', 'published_at', 'views')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(12);

        return [
            'articles' => [
                'data' => collect($paginator->items())->map(fn (Article $article): array => $this->cards->map($article))->values()->all(),
                'links' => $paginator->toArray()['links'],
            ],
        ];
    }
}
