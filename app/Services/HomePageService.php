<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Banner;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;

class HomePageService
{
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
                    ->map(fn (Article $article) => $this->article($article))
                    ->values()
                    ->all(),
            ])
            ->values()
            ->all();

        $banners = Banner::query()
            ->where('is_active', true)
            ->whereIn('position', ['top', 'sidebar'])
            ->get(['id', 'title', 'image', 'link', 'position'])
            ->map(fn (Banner $banner) => [
                'id' => $banner->id,
                'title' => $banner->title,
                'image_url' => ImageService::url($banner->image),
                'link' => $banner->link,
                'position' => $banner->position,
            ]);

        $trending = $published->sortByDesc('views')->take(5);
        $popular = $published->sortByDesc('views')->take(5);

        return [
            'breaking' => $breaking->map(fn (Article $article) => $this->article($article))->values()->all(),
            'hero' => $hero ? $this->article($hero, image: true) : null,
            'featured' => $featured->skip(1)->map(fn (Article $article) => $this->article($article))->values()->all(),
            'latest' => $latest->map(fn (Article $article) => $this->article($article))->values()->all(),
            // T19 will replace this temporary views ordering with TrendingService.
            'trending' => $trending->map(fn (Article $article) => $this->article($article))->values()->all(),
            'popular' => $popular->map(fn (Article $article) => $this->article($article))->values()->all(),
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

    /**
     * @return array<string, mixed>
     */
    private function article(Article $article, bool $image = false): array
    {
        return [
            'id' => $article->id,
            'title' => $article->title,
            'slug' => $article->slug,
            'excerpt' => $article->excerpt,
            'thumb_url' => $article->thumb_url,
            'image_url' => $image ? $article->image_url : null,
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
