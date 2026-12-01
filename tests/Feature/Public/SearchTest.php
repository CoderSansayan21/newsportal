<?php

use App\Models\Article;
use App\Services\SearchService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

beforeEach(function () {
    config(['cache.default' => 'array']);
    Cache::flush();
});

it('shows a prompt for an empty or whitespace-only term without querying articles', function () {
    $service = app(SearchService::class);

    DB::flushQueryLog();
    DB::enableQueryLog();
    $data = $service->search(" \t\n ");

    expect($data['searched'])->toBeFalse()
        ->and($data['articles']['items'])->toBe([])
        ->and(count(DB::getQueryLog()))->toBe(0);

    $this->get('/search?q=%20%20')->assertOk()->assertInertia(
        fn ($page) => $page->component('Public/Search')->where('searched', false),
    );
});

it('matches title, excerpt, and body with title matches first and requires every word', function () {
    $title = Article::factory()->create(['title' => 'Cricket title match', 'excerpt' => 'Nothing else', 'body' => 'A quiet report.']);
    $excerpt = Article::factory()->create(['title' => 'Other story', 'excerpt' => 'Cricket appears here', 'body' => 'A quiet report.']);
    $body = Article::factory()->create(['title' => 'Body story', 'excerpt' => 'Nothing else', 'body' => 'Cricket appears in the body.']);
    $multiWord = Article::factory()->create(['title' => 'Red and blue story', 'excerpt' => 'A complete match', 'body' => 'red blue']);
    $redOnly = Article::factory()->create(['title' => 'Red only story', 'excerpt' => 'A partial match', 'body' => 'red']);

    $data = app(SearchService::class)->search('cricket');
    $ids = collect($data['articles']['items'])->pluck('id')->all();

    expect($ids)->toContain($title->id, $excerpt->id, $body->id)
        ->and($ids[0])->toBe($title->id);

    $multiWordData = app(SearchService::class)->search('red blue');
    expect(collect($multiWordData['articles']['items'])->pluck('id')->all())
        ->toContain($multiWord->id)
        ->not->toContain($redOnly->id);
});

it('never returns drafts or scheduled articles that match the term', function () {
    $draft = Article::factory()->draft()->create(['title' => 'Secret cricket draft']);
    $scheduled = Article::factory()->scheduled()->create(['title' => 'Secret cricket scheduled']);

    $data = app(SearchService::class)->search('Secret cricket');

    expect(collect($data['articles']['items'])->pluck('id')->all())
        ->not->toContain($draft->id, $scheduled->id);
});

it('handles special characters, injection-like input, long terms, and unicode safely', function () {
    $special = Article::factory()->create(['title' => 'Literal %_\\ quote " story']);
    $unicode = Article::factory()->create(['title' => 'தமிழ் செய்திகள்']);
    Article::factory()->create(['title' => 'Unrelated published story']);

    $specialResults = app(SearchService::class)->search('%_\\ "');
    $injectionResults = app(SearchService::class)->search("' OR 1=1 --");
    $longTerm = app(SearchService::class)->search(str_repeat('a', 120));
    $unicodeResults = app(SearchService::class)->search('தமிழ்');

    expect(collect($specialResults['articles']['items'])->pluck('id')->all())->toContain($special->id)
        ->and($injectionResults['articles']['items'])->toBe([])
        ->and(mb_strlen($longTerm['term']))->toBe(100)
        ->and(collect($unicodeResults['articles']['items'])->pluck('id')->all())->toContain($unicode->id);
});

it('treats percent, underscore, exclamation, and backslash as literal search characters', function () {
    $percent = Article::factory()->create(['title' => 'Percent % marker']);
    $underscore = Article::factory()->create(['title' => 'Underscore _ marker']);
    $exclamation = Article::factory()->create(['title' => 'Exclamation ! marker']);
    $backslash = Article::factory()->create(['title' => 'Backslash \\ marker']);

    expect(collect(app(SearchService::class)->search('%')['articles']['items'])->pluck('id')->all())->toContain($percent->id)
        ->and(collect(app(SearchService::class)->search('_')['articles']['items'])->pluck('id')->all())->toContain($underscore->id)
        ->and(collect(app(SearchService::class)->search('!')['articles']['items'])->pluck('id')->all())->toContain($exclamation->id)
        ->and(collect(app(SearchService::class)->search('\\')['articles']['items'])->pluck('id')->all())->toContain($backslash->id);
});

it('builds MySQL full-text SQL without the unsupported ESCAPE clause', function () {
    DB::shouldReceive('getDriverName')->andReturn('mysql');
    $service = app(SearchService::class);
    $method = new ReflectionMethod(SearchService::class, 'fullTextQuery');
    $method->setAccessible(true);
    $sql = $method->invoke($service, 'cricket')->toSql();

    expect($sql)->toContain('MATCH(articles.title, articles.body) AGAINST')
        ->not->toContain('ESCAPE');
});

it('paginates search results and resets invalid pages to the first page', function () {
    Article::factory()->count(25)->create(['title' => 'Pagination search result']);

    $first = $this->get('/search?q=pagination+search');
    $firstPage = $first->viewData('page');
    $firstIds = array_column($firstPage['props']['articles']['items'], 'id');
    $nextUrl = $firstPage['props']['articles']['links']['next'];

    parse_str((string) parse_url($nextUrl, PHP_URL_QUERY), $nextQuery);
    $secondPage = $this->get('/search?'.http_build_query($nextQuery))->viewData('page');
    $secondIds = array_column($secondPage['props']['articles']['items'], 'id');
    $resetPage = $this->get('/search?q=pagination+search&page=999')->viewData('page');

    expect($firstIds)->toHaveCount(12)
        ->and(array_intersect($firstIds, $secondIds))->toBe([])
        ->and(array_column($resetPage['props']['articles']['items'], 'id'))->toBe($firstIds);
});

it('throttles repeated search requests', function () {
    $lastResponse = null;

    foreach (range(1, 61) as $attempt) {
        $lastResponse = $this->get('/search');
    }

    expect($lastResponse->status())->toBe(429);
});
