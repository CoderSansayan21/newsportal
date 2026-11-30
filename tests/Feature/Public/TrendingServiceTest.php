<?php

use App\Models\Article;
use App\Services\TrendingService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    config(['cache.default' => 'array']);
    Cache::flush();
});

it('orders trending articles by recent daily views and ignores older views', function () {
    $olderPublished = Article::factory()->create(['published_at' => now()->subDays(3)]);
    $newerPublished = Article::factory()->create(['published_at' => now()->subDay()]);
    $outsideWindow = Article::factory()->create(['published_at' => now()->subDays(2)]);

    DB::table('article_daily_views')->insert([
        ['article_id' => $olderPublished->id, 'date' => now()->subDays(2)->toDateString(), 'count' => 5],
        ['article_id' => $newerPublished->id, 'date' => now()->subDay()->toDateString(), 'count' => 3],
        ['article_id' => $newerPublished->id, 'date' => now()->toDateString(), 'count' => 3],
        ['article_id' => $outsideWindow->id, 'date' => now()->subDays(8)->toDateString(), 'count' => 100],
    ]);

    $results = app(TrendingService::class)->trending(days: 7);

    expect(collect($results)->pluck('id')->all())
        ->toBe([$newerPublished->id, $olderPublished->id])
        ->not->toContain($outsideWindow->id);
});

it('breaks trending ties by published date', function () {
    $older = Article::factory()->create(['published_at' => now()->subDays(2)]);
    $newer = Article::factory()->create(['published_at' => now()->subDay()]);

    DB::table('article_daily_views')->insert([
        ['article_id' => $older->id, 'date' => now()->toDateString(), 'count' => 4],
        ['article_id' => $newer->id, 'date' => now()->toDateString(), 'count' => 4],
    ]);

    $results = app(TrendingService::class)->trending();

    expect(collect($results)->pluck('id')->all())->toBe([$newer->id, $older->id]);
});

it('orders popular articles by all-time views', function () {
    $low = Article::factory()->create(['views' => 10]);
    $high = Article::factory()->create(['views' => 100]);

    $results = app(TrendingService::class)->popular();

    expect(collect($results)->pluck('id')->first())->toBe($high->id);
});

it('records one view per article per session and counts a fresh session again', function () {
    $article = Article::factory()->create(['views' => 0]);
    $service = app(TrendingService::class);

    session()->put('viewed_articles', []);
    $service->recordView($article);
    $service->recordView($article);

    expect(Article::find($article->id)->views)->toBe(1)
        ->and(DB::table('article_daily_views')->where('article_id', $article->id)->value('count'))->toBe(1);

    session()->forget('viewed_articles');
    $service->recordView($article);

    expect(Article::find($article->id)->views)->toBe(2)
        ->and(DB::table('article_daily_views')->where('article_id', $article->id)->value('count'))->toBe(2);
});

it('creates a new daily row after the date rolls over', function () {
    $article = Article::factory()->create(['views' => 0]);
    $service = app(TrendingService::class);

    Carbon::setTestNow(Carbon::today()->setTime(10, 0));
    session()->put('viewed_articles', []);
    $service->recordView($article);

    Carbon::setTestNow(Carbon::tomorrow()->setTime(10, 0));
    session()->forget('viewed_articles');
    $service->recordView($article);

    expect(DB::table('article_daily_views')->where('article_id', $article->id)->count())->toBe(2)
        ->and(Article::find($article->id)->views)->toBe(2);

    Carbon::setTestNow();
});

it('does not record views for draft or scheduled articles', function () {
    $draft = Article::factory()->draft()->create(['views' => 7]);
    $scheduled = Article::factory()->scheduled()->create(['views' => 9]);
    $service = app(TrendingService::class);

    session()->put('viewed_articles', []);
    $service->recordView($draft);
    $service->recordView($scheduled);

    expect(DB::table('article_daily_views')->count())->toBe(0)
        ->and(Article::find($draft->id)->views)->toBe(7)
        ->and(Article::find($scheduled->id)->views)->toBe(9);
});

it('never includes draft or scheduled articles in trending or popular', function () {
    $draft = Article::factory()->draft()->create(['title' => 'Draft hidden', 'views' => 100]);
    $scheduled = Article::factory()->scheduled()->create(['title' => 'Scheduled hidden', 'views' => 100]);

    DB::table('article_daily_views')->insert([
        ['article_id' => $draft->id, 'date' => now()->toDateString(), 'count' => 100],
        ['article_id' => $scheduled->id, 'date' => now()->toDateString(), 'count' => 100],
    ]);

    $service = app(TrendingService::class);

    expect(json_encode($service->trending()))->not->toContain('hidden')
        ->and(json_encode($service->popular()))->not->toContain('hidden');
});

it('uses TrendingService results on the home page', function () {
    $trending = Article::factory()->create(['title' => 'Recent trending story', 'views' => 1]);
    $popular = Article::factory()->create(['title' => 'All time popular story', 'views' => 200]);

    DB::table('article_daily_views')->insert([
        ['article_id' => $trending->id, 'date' => now()->toDateString(), 'count' => 50],
    ]);

    $response = $this->get('/');

    $response->assertOk();
    $response->assertInertia(
        fn (Assert $page) => $page
            ->component('Public/Home')
            ->where('trending.0.id', $trending->id)
            ->where('popular.0.id', $popular->id),
    );
});
