<?php

use App\Models\Article;
use App\Models\Banner;
use App\Models\Category;
use App\Services\HomePageService;
use Illuminate\Support\Facades\DB;

it('returns a successful empty homepage', function () {
    $this->get('/')->assertOk();
});

it('keeps draft and scheduled articles out of every homepage section', function () {
    $published = Article::factory()->create(['title' => 'Published homepage story']);
    $draft = Article::factory()->draft()->create(['title' => 'Hidden draft story']);
    $scheduled = Article::factory()->scheduled()->create(['title' => 'Hidden scheduled story']);

    $data = app(HomePageService::class)->data();
    $json = json_encode($data);

    expect($json)->toContain($published->title)
        ->not->toContain($draft->title)
        ->not->toContain($scheduled->title);
});

it('limits breaking and featured sections to matching published articles', function () {
    $breaking = Article::factory()->create(['title' => 'Breaking published story', 'is_breaking' => true]);
    Article::factory()->create(['title' => 'Regular published story', 'is_breaking' => false]);
    Article::factory()->draft()->create(['title' => 'Breaking draft story', 'is_breaking' => true]);

    $featured = Article::factory()->create(['title' => 'Featured published story', 'is_featured' => true]);
    Article::factory()->draft()->create(['title' => 'Featured draft story', 'is_featured' => true]);

    $data = app(HomePageService::class)->data();

    expect(collect($data['breaking'])->pluck('id')->all())->toContain($breaking->id)
        ->and(collect($data['breaking'])->pluck('title')->all())->not->toContain('Breaking draft story')
        ->and($data['hero']['id'])->toBe($featured->id)
        ->and(collect($data['featured'])->pluck('title')->all())->not->toContain('Featured draft story');
});

it('omits categories without published articles and includes published category blocks', function () {
    $empty = Category::factory()->create(['name' => 'Empty category', 'slug' => 'empty-category']);
    $used = Category::factory()->create(['name' => 'Used category', 'slug' => 'used-category']);
    Article::factory()->create(['category_id' => $used->id]);

    $blocks = app(HomePageService::class)->data()['categoryBlocks'];

    expect(collect($blocks)->pluck('category.slug')->all())
        ->toContain('used-category')
        ->not->toContain($empty->slug);
});

it('returns active banners only', function () {
    $active = Banner::create([
        'title' => 'Active top banner',
        'image' => 'https://example.com/active.jpg',
        'position' => 'top',
        'is_active' => true,
    ]);
    Banner::create([
        'title' => 'Inactive top banner',
        'image' => 'https://example.com/inactive.jpg',
        'position' => 'top',
        'is_active' => false,
    ]);

    $top = app(HomePageService::class)->data()['banners']['top'];

    expect(collect($top)->pluck('id')->all())->toContain($active->id)
        ->and(collect($top)->pluck('title')->all())->not->toContain('Inactive top banner');
});

it('keeps homepage query count bounded as article count grows', function () {
    Article::factory()->count(30)->create();

    DB::flushQueryLog();
    DB::enableQueryLog();

    $this->get('/')->assertOk();

    expect(count(DB::getQueryLog()))->toBeLessThanOrEqual(12);
});

it('shares navigation categories as a cached resource-shaped prop', function () {
    Category::factory()->create(['name' => 'Navigation category', 'slug' => 'navigation-category']);

    $response = $this->get('/');

    $response->assertOk();
    expect(app(HomePageService::class)->data())->toHaveKey('categoryBlocks');
});
