<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Category;
use App\Models\Page;
use Illuminate\Support\Facades\Cache;

class SitemapService
{
    public const CACHE_KEY = 'seo.sitemap';

    public function xml(): string
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(10), function (): string {
            $urls = collect([
                ['loc' => url('/'), 'lastmod' => now()],
                ['loc' => route('latest'), 'lastmod' => now()],
                ['loc' => route('breaking'), 'lastmod' => now()],
                ['loc' => route('trending'), 'lastmod' => now()],
                ['loc' => route('videos.index'), 'lastmod' => now()],
                ['loc' => route('gallery.index'), 'lastmod' => now()],
                ['loc' => route('categories.index'), 'lastmod' => now()],
                ['loc' => route('faq'), 'lastmod' => now()],
                ['loc' => route('contact.create'), 'lastmod' => now()],
            ]);
            $remaining = 50000 - $urls->count();

            Category::query()->where('is_active', true)->select(['slug', 'updated_at'])->limit($remaining)->cursor()->each(function (Category $category) use ($urls): void {
                $urls->push(['loc' => route('category.show', $category->slug), 'lastmod' => $category->updated_at]);
            });
            $remaining = 50000 - $urls->count();
            Page::query()->where('is_published', true)->select(['slug', 'updated_at'])->limit($remaining)->cursor()->each(function (Page $page) use ($urls): void {
                $urls->push(['loc' => route('page.show', $page->slug), 'lastmod' => $page->updated_at]);
            });

            $remaining = 50000 - $urls->count();
            Article::query()->published()->select(['slug', 'updated_at', 'published_at'])->orderBy('id')->limit($remaining)->cursor()->each(function (Article $article) use ($urls): void {
                $urls->push(['loc' => route('news.show', $article->slug), 'lastmod' => $article->updated_at ?: $article->published_at]);
            });

            $body = $urls->take(50000)->map(fn (array $item) => '<url><loc>'.e($item['loc'], false).'</loc>'.($item['lastmod'] ? '<lastmod>'.$item['lastmod']->toAtomString().'</lastmod>' : '').'</url>')->implode('');

            return '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$body.'</urlset>';
        });
    }

    public static function forget(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
