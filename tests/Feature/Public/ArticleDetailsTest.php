<?php

use App\Models\Article;
use App\Models\GalleryItem;
use App\Models\Tag;
use App\Models\User;
use App\Models\Video;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

it('renders a published article with shaped details, media, and seo props', function () {
    $article = Article::factory()->create([
        'title' => 'Published details story',
        'excerpt' => 'A useful standfirst.',
        'body' => "## Body heading\n\nA story with **Markdown**.",
    ]);
    $tag = Tag::create(['name' => 'Science', 'slug' => 'science']);
    $article->tags()->attach($tag);
    GalleryItem::create(['article_id' => $article->id, 'title' => 'Launch', 'image' => 'https://example.com/gallery.jpg', 'caption' => 'Launch day']);
    Video::create(['article_id' => $article->id, 'title' => 'Watch the story', 'youtube_id' => 'abc123']);

    $response = $this->get('/news/'.$article->slug);

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Public/Article')
        ->where('article.id', $article->id)
        ->where('article.title', 'Published details story')
        ->where('article.tags.0.name', 'Science')
        ->where('article.gallery.0.caption', 'Launch day')
        ->where('article.videos.0.youtube_id', 'abc123')
        ->where('article.reading_time', 1)
        ->where('meta_description', 'A useful standfirst.')
    );
});

it('does not expose authenticated user privilege data on public article pages', function () {
    $article = Article::factory()->create();
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get('/news/'.$article->slug)->assertInertia(fn (Assert $page) => $page
        ->component('Public/Article')
        ->where('auth.user.name', $admin->name)
        ->missing('auth.user.id')
        ->missing('auth.user.email')
        ->missing('auth.user.role')
        ->where('auth.user.is_admin', true)
        ->missing('auth.user.is_active')
        ->missing('auth.user.password')
    );
});

it('returns not found for drafts, scheduled articles, and unknown slugs', function () {
    $draft = Article::factory()->draft()->create(['slug' => 'hidden-draft']);
    $scheduled = Article::factory()->scheduled()->create(['slug' => 'hidden-scheduled']);

    $this->get('/news/'.$draft->slug)->assertNotFound();
    $this->get('/news/'.$scheduled->slug)->assertNotFound();
    $this->get('/news/does-not-exist')->assertNotFound();

    expect(DB::table('article_daily_views')->count())->toBe(0);
});

it('ranks related published articles by shared tags and fills category then overall', function () {
    $article = Article::factory()->create();
    $shared = collect([
        Tag::create(['name' => 'Shared one', 'slug' => 'shared-one']),
        Tag::create(['name' => 'Shared two', 'slug' => 'shared-two']),
    ]);
    $article->tags()->attach($shared->pluck('id'));

    $best = Article::factory()->create(['category_id' => $article->category_id]);
    $best->tags()->attach($shared->pluck('id'));
    $oneMatch = Article::factory()->create(['category_id' => $article->category_id]);
    $oneMatch->tags()->attach([$shared->first()->id]);
    $sameCategory = Article::factory()->create(['category_id' => $article->category_id]);
    $otherCategory = Article::factory()->create();
    Article::factory()->draft()->create(['category_id' => $article->category_id]);
    Article::factory()->scheduled()->create(['category_id' => $article->category_id]);

    $this->get('/news/'.$article->slug)->assertInertia(fn (Assert $page) => $page
        ->component('Public/Article')
        ->where('related.0.id', $best->id)
        ->where('related.1.id', $oneMatch->id)
        ->where('related.2.id', $sameCategory->id)
        ->where('related.3.id', $otherCategory->id)
    );
});

it('records one view per article per session and keeps detail queries bounded', function () {
    $article = Article::factory()->create(['views' => 0]);
    Article::factory()->count(20)->create(['category_id' => $article->category_id]);

    DB::flushQueryLog();
    DB::enableQueryLog();

    $this->get('/news/'.$article->slug)->assertOk();
    $firstQueryCount = count(DB::getQueryLog());
    $this->get('/news/'.$article->slug)->assertOk();

    expect(Article::find($article->id)->views)->toBe(1)
        ->and(DB::table('article_daily_views')->where('article_id', $article->id)->value('count'))->toBe(1)
        ->and($firstQueryCount)->toBeLessThanOrEqual(20);
});

it('does not count a head request', function () {
    $article = Article::factory()->create(['views' => 0]);

    $this->head('/news/'.$article->slug)->assertOk();

    expect(Article::find($article->id)->views)->toBe(0)
        ->and(DB::table('article_daily_views')->where('article_id', $article->id)->count())->toBe(0);
});
