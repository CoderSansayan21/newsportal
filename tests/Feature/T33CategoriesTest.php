<?php

use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use Inertia\Testing\AssertableInertia as Assert;

it('lists active categories with published article counts only', function () {
    $news = Category::factory()->create(['name' => 'News', 'description' => 'Current stories']);
    $empty = Category::factory()->create(['name' => 'Empty']);
    Category::factory()->create(['name' => 'Inactive', 'is_active' => false]);
    Article::factory()->count(2)->create(['category_id' => $news->id]);
    Article::factory()->draft()->create(['category_id' => $news->id]);
    Article::factory()->scheduled()->create(['category_id' => $news->id]);

    $this->get('/categories')->assertInertia(fn (Assert $page) => $page
        ->has('categories', 2)
        ->where('categories.0.name', 'Empty')
        ->where('categories.0.published_articles_count', 0)
        ->where('categories.1.name', 'News')
        ->where('categories.1.description', 'Current stories')
        ->where('categories.1.published_articles_count', 2)
        ->where('seo.title', 'Categories | '.config('app.name'))
    );
});

it('shows a friendly empty categories page and adds it to the sitemap', function () {
    $this->get('/categories')->assertInertia(fn (Assert $page) => $page->where('categories', []));

    Cache::forget('seo.sitemap');
    $this->get('/sitemap.xml')->assertSee(route('categories.index'), false);
});
