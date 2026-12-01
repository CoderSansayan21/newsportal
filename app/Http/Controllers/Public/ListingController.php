<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ArticleListingService;
use Inertia\Inertia;
use Inertia\Response;

class ListingController extends Controller
{
    public function latest(ArticleListingService $listings): Response
    {
        return Inertia::render('Public/Listing', [
            'title' => 'Latest News',
            'description' => 'The newest published stories from Ellsiax News.',
            'seoTitle' => 'Latest News',
            'articles' => $listings->latest(),
        ]);
    }

    public function category(Category $category, ArticleListingService $listings): Response
    {
        return Inertia::render('Public/Listing', [
            'title' => $category->name,
            'description' => 'The latest published '.$category->name.' news from Ellsiax News.',
            'seoTitle' => $category->name.' News',
            'category' => [
                'name' => $category->name,
                'slug' => $category->slug,
            ],
            'articles' => $listings->category($category),
        ]);
    }

    public function breaking(ArticleListingService $listings): Response
    {
        return Inertia::render('Public/Listing', [
            'title' => 'Breaking News',
            'description' => 'The latest breaking stories from Ellsiax News.',
            'seoTitle' => 'Breaking News',
            'articles' => $listings->breaking(),
        ]);
    }

    public function trending(ArticleListingService $listings): Response
    {
        return Inertia::render('Public/Listing', [
            'title' => 'Trending News',
            'description' => 'The most-read stories from the last seven days.',
            'seoTitle' => 'Trending News',
            'articles' => $listings->trending(),
        ]);
    }
}
