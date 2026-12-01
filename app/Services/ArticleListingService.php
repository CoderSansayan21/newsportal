<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\Cursor;
use Illuminate\Support\Collection;
use UnexpectedValueException;

class ArticleListingService
{
    private const PER_PAGE = 12;

    public function __construct(
        private ArticleCardMapper $cards,
        private TrendingService $trending,
    ) {}

    /**
     * @return array{items: array<int, array<string, mixed>>, links: array{next: ?string, previous: ?string}}
     */
    public function latest(): array
    {
        return $this->paginate($this->publishedQuery());
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, links: array{next: ?string, previous: ?string}}
     */
    public function category(Category $category): array
    {
        return $this->paginate($this->publishedQuery()->where('category_id', $category->id));
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, links: array{next: ?string, previous: ?string}}
     */
    public function breaking(): array
    {
        return $this->paginate($this->publishedQuery()->where('is_breaking', true));
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, links: array{next: null, previous: null}}
     */
    public function trending(): array
    {
        return [
            'items' => $this->trending->trending(limit: 20, days: 7),
            'links' => ['next' => null, 'previous' => null],
        ];
    }

    /** @return Collection<int, Article> */
    public function feedArticles()
    {
        return $this->publishedQuery()->addSelect('body')->limit(20)->get();
    }

    /**
     * @return Builder<Article>
     */
    private function publishedQuery(): Builder
    {
        return Article::query()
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
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, links: array{next: ?string, previous: ?string}}
     */
    private function paginate(Builder $query): array
    {
        $paginator = $query->cursorPaginate(
            self::PER_PAGE,
            $this->cardColumns(),
            'cursor',
            $this->cursorFromRequest(),
        );

        return [
            'items' => collect($paginator->items())
                ->map(fn (Article $article): array => $this->cards->map($article))
                ->values()
                ->all(),
            'links' => [
                'next' => $paginator->nextPageUrl(),
                'previous' => $paginator->previousPageUrl(),
            ],
        ];
    }

    private function cursorFromRequest(): ?Cursor
    {
        $encoded = request()->query('cursor');

        if (! is_string($encoded) || $encoded === '') {
            return null;
        }

        $cursor = Cursor::fromEncoded($encoded);

        if (! $cursor) {
            request()->query->remove('cursor');

            return null;
        }

        try {
            $publishedAt = $cursor->parameter('published_at');
            $id = $cursor->parameter('id');
        } catch (UnexpectedValueException) {
            request()->query->remove('cursor');

            return null;
        }

        if (! is_string($publishedAt) || ! is_numeric($id)) {
            request()->query->remove('cursor');

            return null;
        }

        return $cursor;
    }

    /**
     * @return array<int, string>
     */
    private function cardColumns(): array
    {
        return [
            'id',
            'category_id',
            'author_id',
            'title',
            'slug',
            'excerpt',
            'image',
            'published_at',
            'views',
        ];
    }
}
