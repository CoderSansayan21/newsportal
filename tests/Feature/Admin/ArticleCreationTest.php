<?php

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Author;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function articlePayload(array $overrides = []): array
{
    return array_merge([
        'title' => 'A verified article title',
        'excerpt' => 'A short article summary.',
        'body' => 'Article body in **Markdown**.',
        'category_id' => Category::factory()->create()->id,
        'author_id' => Author::factory()->create()->id,
        'status' => ArticleStatus::Draft->value,
        'published_at' => null,
        'tag_ids' => [Tag::create(['name' => 'News tag', 'slug' => 'news-tag'])->id],
        'is_featured' => false,
        'is_breaking' => false,
        'on_homepage' => true,
    ], $overrides);
}

it('allows an admin to create a draft without an image and attach tags', function () {
    $admin = User::factory()->admin()->create();
    $payload = articlePayload();

    $response = $this->actingAs($admin)->post(route('admin.articles.store'), $payload);

    $response->assertRedirect(route('admin.articles.index'));
    $article = Article::firstOrFail();

    expect($article->status)->toBe(ArticleStatus::Draft)
        ->and($article->image)->toBeNull();

    expect($article->tags)->toHaveCount(1);
    expect(Article::published()->whereKey($article)->exists())->toBeFalse();
});

it('allows an admin to create a published article with an image', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();
    $publishedAt = now()->subMinute()->format('Y-m-d\\TH:i');
    $payload = articlePayload([
        'status' => ArticleStatus::Published->value,
        'published_at' => $publishedAt,
        'image' => UploadedFile::fake()->image('cover.png', 1600, 900),
    ]);

    $response = $this->actingAs($admin)->post(route('admin.articles.store'), $payload);

    $response->assertRedirect(route('admin.articles.index'));
    $article = Article::firstOrFail();

    expect($article->status)->toBe(ArticleStatus::Published)
        ->and($article->published_at->format('Y-m-d H:i'))->toBe(now()->subMinute()->format('Y-m-d H:i'))
        ->and($article->image)->toEndWith('.webp');

    Storage::disk('public')->assertExists($article->image);
    Storage::disk('public')->assertExists($article->thumb_url ? str_replace('/storage/', '', $article->thumb_url) : '');
    expect(Article::published()->whereKey($article)->exists())->toBeTrue();
});

it('keeps scheduled articles out of the public published scope', function () {
    $admin = User::factory()->admin()->create();
    $payload = articlePayload([
        'status' => ArticleStatus::Published->value,
        'published_at' => now()->addDay()->format('Y-m-d\\TH:i'),
    ]);

    $response = $this->actingAs($admin)->post(route('admin.articles.store'), $payload);

    $response->assertRedirect(route('admin.articles.index'));
    $article = Article::firstOrFail();

    expect($article->published_at->isFuture())->toBeTrue()
        ->and(Article::published()->whereKey($article)->exists())->toBeFalse();
});

it('rejects a missing title and an invalid image', function () {
    $admin = User::factory()->admin()->create();
    $payload = articlePayload([
        'title' => '',
        'image' => UploadedFile::fake()->create('not-an-image.pdf', 100, 'application/pdf'),
    ]);

    $response = $this->actingAs($admin)->post(route('admin.articles.store'), $payload);

    $response->assertSessionHasErrors(['title', 'image']);
    expect(Article::count())->toBe(0);
});

it('forbids non-admin users from creating an article', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('admin.articles.store'), articlePayload());

    $response->assertForbidden();
    expect(Article::count())->toBe(0);
});
