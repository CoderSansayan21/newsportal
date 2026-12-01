<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SearchService
{
    private const PER_PAGE = 12;

    public function __construct(private ArticleCardMapper $cards) {}

    /**
     * @return array{term: string, searched: bool, articles: array{items: array<int, array<string, mixed>>, links: array{next: ?string, previous: ?string}}, resultCount: null}
     */
    public function search(string $term): array
    {
        $normalizedTerm = $this->normalize($term);

        if ($normalizedTerm === '') {
            return [
                'term' => '',
                'searched' => false,
                'articles' => $this->emptyResults(),
                'resultCount' => null,
            ];
        }

        $query = $this->likeQuery($normalizedTerm);

        if ($this->usesFullText() && Str::length($normalizedTerm) >= 3) {
            $fullTextQuery = $this->fullTextQuery($normalizedTerm);

            if ($fullTextQuery->exists()) {
                $query = $fullTextQuery;
            }
        }

        return [
            'term' => $normalizedTerm,
            'searched' => true,
            'articles' => $this->paginate($query),
            'resultCount' => null,
        ];
    }

    private function normalize(string $term): string
    {
        $term = preg_replace('/[\p{Cc}\p{Cf}]+/u', ' ', $term) ?? $term;
        $term = preg_replace('/\s+/u', ' ', trim($term)) ?? trim($term);

        return Str::substr($term, 0, 100);
    }

    private function usesFullText(): bool
    {
        return in_array(DB::getDriverName(), ['mysql', 'mariadb'], true);
    }

    /**
     * @return Builder<Article>
     */
    private function baseQuery(): Builder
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
            ]);
    }

    /**
     * @return Builder<Article>
     */
    private function likeQuery(string $term): Builder
    {
        $query = $this->baseQuery();
        $titlePattern = '%'.$this->escapeLike($term).'%';

        $query->selectRaw('CASE WHEN '.$this->likeSql('LOWER(articles.title)').' THEN 1 ELSE 0 END AS title_match', [$titlePattern]);

        foreach ($this->words($term) as $word) {
            $pattern = '%'.$this->escapeLike($word).'%';

            $query->where(function (Builder $match) use ($pattern): void {
                $match->whereRaw($this->likeSql('articles.title'), [$pattern])
                    ->orWhereRaw($this->likeSql('articles.excerpt'), [$pattern])
                    ->orWhereRaw($this->likeSql('articles.body'), [$pattern]);
            });
        }

        return $query
            ->orderByDesc('title_match')
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    /**
     * @return Builder<Article>
     */
    private function fullTextQuery(string $term): Builder
    {
        $query = $this->baseQuery();
        $match = 'MATCH(articles.title, articles.body) AGAINST (? IN NATURAL LANGUAGE MODE)';
        $titlePattern = '%'.$this->escapeLike($term).'%';

        return $query
            ->selectRaw($match.' AS relevance', [$term])
            ->selectRaw('CASE WHEN '.$this->likeSql('LOWER(articles.title)').' THEN 1 ELSE 0 END AS title_match', [$titlePattern])
            ->whereRaw($match, [$term])
            ->orderByDesc('title_match')
            ->orderByDesc('relevance')
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    /**
     * @return array<int, string>
     */
    private function words(string $term): array
    {
        return preg_split('/\s+/u', $term, -1, PREG_SPLIT_NO_EMPTY) ?: [$term];
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }

    private function likeSql(string $column): string
    {
        return $column.' LIKE ?'.($this->usesFullText() ? '' : " ESCAPE '\\'");
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, links: array{next: null, previous: null}}
     */
    private function emptyResults(): array
    {
        return [
            'items' => [],
            'links' => ['next' => null, 'previous' => null],
        ];
    }

    /**
     * @return array{items: array<int, array<string, mixed>>, links: array{next: ?string, previous: ?string}}
     */
    private function paginate(Builder $query): array
    {
        $page = $this->pageFromRequest();
        $firstPageQuery = clone $query;
        $paginator = $query->simplePaginate(self::PER_PAGE, ['*'], 'page', $page);

        if ($page > 1 && $paginator->isEmpty()) {
            request()->query->remove('page');
            $paginator = $firstPageQuery->simplePaginate(self::PER_PAGE, ['*'], 'page', 1);
        }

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

    private function pageFromRequest(): int
    {
        $page = request()->query('page');

        if (! is_string($page) || ! ctype_digit($page) || (int) $page < 1) {
            request()->query->remove('page');

            return 1;
        }

        return (int) $page;
    }
}
