<?php

namespace App\Services;

use App\Models\Page;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PageService
{
    private const CACHE_KEY = 'public.pages';

    public function __construct(private UniqueSlugService $slugs) {}

    public function create(array $data): Page
    {
        $page = DB::transaction(fn () => Page::create([
            'title' => $data['title'],
            'slug' => $this->slugs->make($data['slug'] ?: $data['title'], Page::class, 'page'),
            'content' => $data['content'],
            'is_published' => (bool) ($data['is_published'] ?? false),
        ]));
        Cache::forget(self::CACHE_KEY);
        SitemapService::forget();

        return $page;
    }

    public function update(Page $page, array $data): Page
    {
        DB::transaction(fn () => $page->update([
            'title' => $data['title'],
            'content' => $data['content'],
            'is_published' => (bool) ($data['is_published'] ?? false),
        ]));
        Cache::forget(self::CACHE_KEY);
        SitemapService::forget();

        return $page->refresh();
    }

    public function delete(Page $page): void
    {
        $page->delete();
        Cache::forget(self::CACHE_KEY);
        SitemapService::forget();
    }

    /** @return array<int, array{id: int, slug: string, title: string}> */
    public function published(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(10), fn () => Page::query()
            ->where('is_published', true)
            ->orderBy('title')
            ->get(['id', 'slug', 'title'])
            ->toArray());
    }
}
