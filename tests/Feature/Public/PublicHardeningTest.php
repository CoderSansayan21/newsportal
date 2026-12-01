<?php

use App\Models\Article;
use App\Models\Tag;
use App\Services\RelatedArticlesService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    config(['cache.default' => 'array']);
    Cache::flush();
});

it('renders a friendly empty homepage with no articles or categories', function () {
    $this->get('/')->assertOk()->assertInertia(fn ($page) => $page
        ->component('Public/Home')
        ->where('hero', null)
        ->has('breaking', 0)
        ->has('categoryBlocks', 0)
    );
});

it('renders trending with no daily views without an error', function () {
    Article::factory()->create(['title' => 'No daily views story']);

    $this->get('/trending')->assertOk()->assertInertia(fn ($page) => $page
        ->component('Public/Listing')
        ->has('articles.items', 0)
    );
});

it('returns no related articles when the current article has no candidates', function () {
    $article = Article::factory()->create();

    expect(app(RelatedArticlesService::class)->for($article->load('tags')))->toBe([]);
});

it('does not return unpublished related articles when no published match exists', function () {
    $article = Article::factory()->create();
    $tag = Tag::create(['name' => 'Exclusive', 'slug' => 'exclusive']);
    $article->tags()->attach($tag);
    $draft = Article::factory()->draft()->create();
    $draft->tags()->attach($tag);
    $scheduled = Article::factory()->scheduled()->create();
    $scheduled->tags()->attach($tag);

    $related = app(RelatedArticlesService::class)->for($article->load('tags'));

    expect(collect($related)->pluck('id')->all())
        ->toBe([])
        ->not->toContain($article->id, $draft->id, $scheduled->id);
});

it('makes a scheduled article public exactly at its publish time', function () {
    Carbon::setTestNow(Carbon::parse('2026-01-01 12:00:00'));
    $article = Article::factory()->scheduled()->create(['published_at' => now()->addMinute()]);

    expect(Article::published()->whereKey($article->id)->exists())->toBeFalse();

    Carbon::setTestNow(Carbon::parse('2026-01-01 12:01:00'));

    expect(Article::published()->whereKey($article->id)->exists())->toBeTrue();
    Carbon::setTestNow();
});

it('counts a viewed article once per session and again for a different session', function () {
    $article = Article::factory()->create(['views' => 0]);

    $this->get('/news/'.$article->slug)->assertOk();
    $this->get('/news/'.$article->slug)->assertOk();
    $this->withSession(['viewed_articles' => []])->get('/news/'.$article->slug)->assertOk();

    expect(Article::find($article->id)->views)->toBe(2)
        ->and(DB::table('article_daily_views')->where('article_id', $article->id)->value('count'))->toBe(2);
});
