<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Support\Collection;

class RelatedArticlesService
{
    public function __construct(private ArticleCardMapper $cards) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function for(Article $article, int $limit = 4): array
    {
        if ($limit < 1) {
            return [];
        }

        $tagIds = $article->tags->pluck('id')->all();
        $rankedIds = [];

        if ($tagIds !== []) {
            $rankedIds = Article::query()
                ->published()
                ->join('article_tag as candidate_tags', 'candidate_tags.article_id', '=', 'articles.id')
                ->where('candidate_tags.article_id', '<>', $article->id)
                ->whereIn('candidate_tags.tag_id', $tagIds)
                ->select('candidate_tags.article_id')
                ->selectRaw('COUNT(*) as shared_tag_count')
                ->groupBy('candidate_tags.article_id', 'articles.published_at', 'articles.id')
                ->orderByDesc('shared_tag_count')
                ->orderByDesc('articles.published_at')
                ->orderByDesc('articles.id')
                ->limit($limit)
                ->pluck('candidate_tags.article_id')
                ->all();
        }

        $ranked = $this->articlesByIds($rankedIds);
        $selectedIds = [$article->id, ...$ranked->pluck('id')->all()];
        $remaining = $limit - $ranked->count();

        if ($remaining > 0) {
            $fallback = Article::query()
                ->published()
                ->where('category_id', $article->category_id)
                ->whereNotIn('id', $selectedIds)
                ->with(['category:id,name,slug', 'author:id,name'])
                ->select($this->cardColumns())
                ->latest('published_at')
                ->latest('id')
                ->limit($remaining)
                ->get();

            $ranked = $ranked->concat($fallback);
            $selectedIds = [...$selectedIds, ...$fallback->pluck('id')->all()];
            $remaining = $limit - $ranked->count();
        }

        if ($remaining > 0) {
            $fallback = Article::query()
                ->published()
                ->whereNotIn('id', $selectedIds)
                ->with(['category:id,name,slug', 'author:id,name'])
                ->select($this->cardColumns())
                ->latest('published_at')
                ->latest('id')
                ->limit($remaining)
                ->get();

            $ranked = $ranked->concat($fallback);
        }

        return $ranked->take($limit)
            ->map(fn (Article $related): array => $this->cards->map($related))
            ->values()
            ->all();
    }

    /**
     * @param  array<int, int|string>  $ids
     * @return Collection<int, Article>
     */
    private function articlesByIds(array $ids): Collection
    {
        if ($ids === []) {
            return collect();
        }

        $order = array_flip($ids);

        return Article::query()
            ->published()
            ->whereIn('id', $ids)
            ->with(['category:id,name,slug', 'author:id,name'])
            ->select($this->cardColumns())
            ->get()
            ->sortBy(fn (Article $article): int => $order[$article->id])
            ->values();
    }

    /**
     * @return array<int, string>
     */
    private function cardColumns(): array
    {
        return [
            'id', 'category_id', 'author_id', 'title', 'slug', 'excerpt',
            'image', 'published_at', 'views',
        ];
    }
}
