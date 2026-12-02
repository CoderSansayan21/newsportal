<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Banner;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;

class HomePageService
{
    public function __construct(
        private TrendingService $trending,
        private ArticleCardMapper $cards,
        private VideoService $videos,
    ) {}

    public function data(): array
    {
        $published = $this->articleQuery()
            ->latest('published_at')
            ->latest('id')
            ->get();

        $breaking = $published->where('is_breaking', true)->take(5);
        $featured = $published->where('is_featured', true)->take(3);

        if ($featured->isEmpty()) {
            $featured = $published->take(1);
        }

        $heroIds = $featured->pluck('id');
        $hero = $featured->first();

        $latest = $published
            ->where('on_homepage', true)
            ->reject(fn (Article $article) => $heroIds->contains($article->id))
            ->take(8);

        $categories = Category::query()
            ->whereHas('articles', fn (Builder $query) => $query->published())
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        $categoryArticles = $published->groupBy('category_id');

        $categoryBlocks = $categories
            ->map(fn (Category $category) => [
                'category' => [
                    'name' => $category->name,
                    'slug' => $category->slug,
                ],
                'articles' => $categoryArticles
                    ->get($category->id, collect())
                    ->take(4)
                    ->map(fn (Article $article) => $this->cards->map($article))
                    ->values()
                    ->all(),
            ])
            ->values()
            ->all();

        $banners = Banner::query()
            ->active()
            ->whereIn('position', ['top', 'sidebar'])
            ->orderBy('sort_order')
            ->get(['id', 'title', 'image', 'link', 'position'])
            ->map(fn (Banner $banner) => [
                'id' => $banner->id,
                'title' => $banner->title,
                'image_url' => ImageService::url($banner->image),
                'link' => $banner->link,
                'external' => filled($banner->link) && ! str_starts_with($banner->link, url('/')),
                'position' => $banner->position,
            ]);

        return [
            'breaking' => $breaking->map(fn (Article $article) => $this->cards->map($article))->values()->all(),
            'hero' => $hero ? $this->cards->map($hero, image: true) : null,
            'featured' => $featured->skip(1)->map(fn (Article $article) => $this->cards->map($article))->values()->all(),
            'latest' => $latest->map(fn (Article $article) => $this->cards->map($article))->values()->all(),
            'trending' => $this->trending->trending(),
            'popular' => $this->trending->popular(),
            'videos' => $this->videos->latest(4),
            'categoryBlocks' => $categoryBlocks,
            'banners' => [
                'top' => $banners->where('position', 'top')->values()->all(),
                'sidebar' => $banners->where('position', 'sidebar')->values()->all(),
            ],
        ];
    }

    private function articleQuery(): Builder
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
                'status',
                'is_breaking',
                'is_featured',
                'on_homepage',
                'published_at',
                'views',
            ]);
    }
}
