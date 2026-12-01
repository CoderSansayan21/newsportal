<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ArticleListingService;
use App\Services\SeoService;
use App\Services\SettingService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ListingController extends Controller
{
    public function latest(Request $request, ArticleListingService $listings, SeoService $seo): Response
    {
        return Inertia::render('Public/Listing', [
            'title' => 'Latest News',
            'description' => 'The newest published stories from the site.',
            'seoTitle' => 'Latest News',
            'articles' => $listings->latest(),
            'seo' => $seo->page($request, 'Latest News', 'The newest published stories from the site.'),
        ]);
    }

    public function category(Request $request, Category $category, ArticleListingService $listings, SeoService $seo, SettingService $settings): Response
    {
        return Inertia::render('Public/Listing', [
            'title' => $category->name,
            'description' => 'The latest published '.$category->name.' news from the site.',
            'seoTitle' => $category->name.' News',
            'category' => [
                'name' => $category->name,
                'slug' => $category->slug,
            ],
            'articles' => $listings->category($category),
            'seo' => $seo->page($request, $category->name.' News', 'The latest published '.$category->name.' news from the site.', ['json_ld' => [[
                '@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => $settings->site()['name'], 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => $category->name, 'item' => route('category.show', $category->slug)],
                ],
            ]]]),
        ]);
    }

    public function breaking(Request $request, ArticleListingService $listings, SeoService $seo): Response
    {
        return Inertia::render('Public/Listing', [
            'title' => 'Breaking News',
            'description' => 'The latest breaking stories from the site.',
            'seoTitle' => 'Breaking News',
            'articles' => $listings->breaking(),
            'seo' => $seo->page($request, 'Breaking News', 'The latest breaking stories from the site.'),
        ]);
    }

    public function trending(Request $request, ArticleListingService $listings, SeoService $seo): Response
    {
        return Inertia::render('Public/Listing', [
            'title' => 'Trending News',
            'description' => 'The most-read stories from the last seven days.',
            'seoTitle' => 'Trending News',
            'articles' => $listings->trending(),
            'seo' => $seo->page($request, 'Trending News', 'The most-read stories from the last seven days.'),
        ]);
    }
}
