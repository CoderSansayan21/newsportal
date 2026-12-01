<?php

use App\Models\Article;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    config(['cache.default' => 'array']);
    Cache::flush();
});

it('lists only published articles on latest and breaking pages', function () {
    $published = Article::factory()->create(['title' => 'Latest published', 'is_breaking' => true, 'published_at' => now()]);
    Article::factory()->draft()->create(['title' => 'Latest draft', 'is_breaking' => true]);
    Article::factory()->scheduled()->create(['title' => 'Latest scheduled', 'is_breaking' => true]);
    Article::factory()->create(['title' => 'Regular published', 'is_breaking' => false, 'published_at' => now()->subDay()]);

    $this->get('/latest')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Public/Listing')
        ->where('title', 'Latest News')
        ->where('articles.items.0.id', $published->id)
        ->has('articles.items', 2)
    );

    $this->get('/breaking')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Public/Listing')
        ->has('articles.items', 1)
        ->where('articles.items.0.id', $published->id)
    );
});

it('lists a category, returns 404 for an unknown category, and renders an empty category', function () {
    $category = Category::factory()->create(['name' => 'Science', 'slug' => 'science']);
    $article = Article::factory()->create(['category_id' => $category->id]);
    Article::factory()->create();
    $empty = Category::factory()->create(['name' => 'Empty', 'slug' => 'empty']);

    $this->get('/category/'.$category->slug)->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Public/Listing')
        ->where('title', 'Science')
        ->where('category.slug', 'science')
        ->has('articles.items', 1)
        ->where('articles.items.0.id', $article->id)
    );

    $this->get('/category/does-not-exist')->assertNotFound();

    $this->get('/category/'.$empty->slug)->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Public/Listing')
        ->has('articles.items', 0)
    );
});

it('uses the seven-day TrendingService ordering on the trending page', function () {
    $low = Article::factory()->create(['title' => 'Lower trending', 'views' => 1]);
    $high = Article::factory()->create(['title' => 'Higher trending', 'views' => 2]);
    Article::factory()->draft()->create(['title' => 'Hidden trending']);

    DB::table('article_daily_views')->insert([
        ['article_id' => $low->id, 'date' => now()->toDateString(), 'count' => 3],
        ['article_id' => $high->id, 'date' => now()->toDateString(), 'count' => 8],
    ]);

    $this->get('/trending')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Public/Listing')
        ->where('articles.items.0.id', $high->id)
        ->where('articles.items.1.id', $low->id)
        ->has('articles.items', 2)
        ->where('articles.links.next', null)
    );
});

it('paginates latest articles by cursor without duplicates and resets an invalid cursor', function () {
    Article::factory()->count(25)->create();

    $first = $this->get('/latest');
    $firstPage = $first->viewData('page');
    $firstIds = array_column($firstPage['props']['articles']['items'], 'id');
    $nextUrl = $firstPage['props']['articles']['links']['next'];

    expect($first->status())->toBe(200)
        ->and($firstIds)->toHaveCount(12)
        ->and($nextUrl)->not->toBeNull();

    parse_str((string) parse_url($nextUrl, PHP_URL_QUERY), $nextQuery);
    $second = $this->get('/latest?'.http_build_query($nextQuery));
    $second->assertOk();
    $secondPage = $second->viewData('page');
    $secondIds = array_column($secondPage['props']['articles']['items'], 'id');
    $resetPage = $this->get('/latest?cursor=not-a-valid-cursor')->viewData('page');

    expect($second->status())->toBe(200)
        ->and(array_intersect($firstIds, $secondIds))->toBe([])
        ->and(array_column($resetPage['props']['articles']['items'], 'id'))->toBe($firstIds);
});

it('keeps listing query counts bounded as article counts grow', function () {
    $category = Category::factory()->create();
    Article::factory()->count(30)->create(['category_id' => $category->id]);
    Article::factory()->count(30)->create(['is_breaking' => true]);

    foreach (['/latest', '/category/'.$category->slug, '/breaking', '/trending'] as $path) {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $this->get($path)->assertOk();

        expect(count(DB::getQueryLog()))->toBeLessThanOrEqual(10);
    }
});
