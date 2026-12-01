<?php

use App\Models\Article;
use App\Models\Author;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

it('protects taxonomy routes for guests and non-admins', function () {
    foreach (['categories', 'tags', 'authors'] as $resource) {
        $this->get("/admin/{$resource}")->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['is_active' => true]))->get("/admin/{$resource}")->assertForbidden();
        auth()->logout();
    }
});

it('supports taxonomy CRUD, searches, counts, and unique slugs', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post('/admin/categories', ['name' => 'World News', 'description' => 'Global stories'])->assertRedirect();
    $this->actingAs($admin)->post('/admin/categories', ['name' => 'World News'])->assertRedirect();
    expect(Category::where('name', 'World News')->pluck('slug')->all())->toBe(['world-news', 'world-news-2']);
    $this->actingAs($admin)->post('/admin/tags', ['name' => 'Politics'])->assertRedirect();
    $this->actingAs($admin)->post('/admin/tags', ['name' => 'Politics'])->assertRedirect();
    expect(Tag::where('name', 'Politics')->pluck('slug')->all())->toBe(['politics', 'politics-2']);
    $this->actingAs($admin)->post('/admin/authors', ['name' => 'A Reporter', 'bio' => 'Bio'])->assertRedirect();
    $this->actingAs($admin)->get('/admin/categories?q=World')->assertInertia(fn (Assert $page) => $page->where('categories.data.0.articles_count', 0));
});

it('protects category and author deletion while allowing tag detach', function () {
    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();
    $author = Author::factory()->create();
    $article = Article::factory()->create(['category_id' => $category->id, 'author_id' => $author->id]);
    $tag = Tag::create(['name' => 'Detach me', 'slug' => 'detach-me']);
    $article->tags()->attach($tag);

    $this->actingAs($admin)->delete(route('admin.categories.destroy', $category))->assertRedirect()->assertSessionHas('error');
    $this->actingAs($admin)->delete(route('admin.authors.destroy', $author))->assertRedirect()->assertSessionHas('error');
    $this->actingAs($admin)->delete(route('admin.tags.destroy', $tag))->assertRedirect();
    expect(Category::find($category->id))->not->toBeNull()->and(Author::find($author->id))->not->toBeNull()->and($article->tags()->count())->toBe(0);
});

it('provides JSON quick add without an Inertia visit', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->postJson(route('admin.categories.quick'), ['name' => 'Quick Category'])->assertCreated()->assertJsonPath('category.name', 'Quick Category');
    $this->actingAs($admin)->postJson(route('admin.tags.quick'), ['name' => 'Quick Tag'])->assertCreated()->assertJsonPath('tag.name', 'Quick Tag');
    $this->actingAs($admin)->postJson(route('admin.authors.quick'), ['name' => 'Quick Author'])->assertCreated()->assertJsonPath('author.name', 'Quick Author');
});

it('validates and replaces author photos through ImageService', function () {
    Storage::fake('public');
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin)->post('/admin/authors', ['name' => 'Photo Author', 'photo' => UploadedFile::fake()->image('one.jpg')])->assertRedirect();
    $author = Author::where('name', 'Photo Author')->first();
    $old = $author->photo;
    $this->actingAs($admin)->put(route('admin.authors.update', $author), ['name' => $author->name, 'photo' => UploadedFile::fake()->image('two.png')])->assertRedirect();
    expect($author->refresh()->photo)->not->toBe($old);
    Storage::disk('public')->assertMissing($old);
    $this->actingAs($admin)->post('/admin/authors', ['name' => 'Bad', 'photo' => UploadedFile::fake()->create('bad.pdf', 10, 'application/pdf')])->assertSessionHasErrors('photo');
});
