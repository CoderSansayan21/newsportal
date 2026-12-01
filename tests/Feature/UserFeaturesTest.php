<?php

use App\Enums\CommentStatus;
use App\Models\Article;
use App\Models\Comment;
use App\Models\Subscriber;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('requires authentication to comment and stores user comments as pending', function () {
    $article = Article::factory()->create(['slug' => 'comment-story']);

    $this->post('/news/'.$article->slug.'/comments', ['body' => 'A useful comment'])
        ->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())->post('/news/'.$article->slug.'/comments', ['body' => 'A useful comment'])
        ->assertRedirect();

    expect(Comment::query()->where('article_id', $article->id)->value('status'))->toBe(CommentStatus::Pending);
});

it('only exposes approved comments and counts them on article details', function () {
    $article = Article::factory()->create(['slug' => 'visible-comments']);
    $approved = Comment::factory()->create(['article_id' => $article->id, 'body' => 'Approved body']);
    Comment::factory()->pending()->create(['article_id' => $article->id, 'body' => 'Pending body']);

    $this->get('/news/'.$article->slug)->assertInertia(fn (Assert $page) => $page
        ->component('Public/Article')
        ->where('comment_count', 1)
        ->where('comments.0.id', $approved->id)
        ->missing('comments.1')
    );
});

it('rejects comments on unpublished articles', function () {
    $article = Article::factory()->draft()->create(['slug' => 'draft-comments']);

    $this->actingAs(User::factory()->create())->post('/news/'.$article->slug.'/comments', ['body' => 'Nope'])->assertNotFound();
});

it('toggles a favourite without creating duplicates and excludes unpublished favourites', function () {
    $user = User::factory()->create();
    $article = Article::factory()->create(['slug' => 'favourite-story']);

    $this->actingAs($user)->post('/news/'.$article->slug.'/favourite')->assertRedirect();
    $this->assertDatabaseCount('favourites', 1);
    $this->actingAs($user)->post('/news/'.$article->slug.'/favourite')->assertRedirect();
    $this->assertDatabaseCount('favourites', 0);
    $user->favourites()->attach($article);
    $draft = Article::factory()->draft()->create();
    $user->favourites()->attach($draft);

    $this->actingAs($user)->get('/account/favourites')->assertInertia(fn (Assert $page) => $page
        ->component('Account/Favourites')
        ->where('articles.data.0.id', $article->id)
        ->missing('articles.data.1')
    );
});

it('shows favourite state on details and redirects guests to login', function () {
    $article = Article::factory()->create(['slug' => 'saved-story']);
    $user = User::factory()->create();
    $user->favourites()->attach($article);

    $this->actingAs($user)->get('/news/'.$article->slug)->assertInertia(fn (Assert $page) => $page->where('isFavourited', true));
    auth()->logout();
    $this->post('/news/'.$article->slug.'/favourite')->assertRedirect(route('login'));
});

it('subscribes with a normalized email and handles duplicates gracefully', function () {
    $this->from('/')->post('/newsletter/subscribe', ['email' => ' Reader@Example.COM '])->assertRedirect('/');
    $this->assertDatabaseHas('subscribers', ['email' => 'reader@example.com']);
    $this->from('/')->post('/newsletter/subscribe', ['email' => 'reader@example.com'])->assertSessionHas('newsletter', 'You are already subscribed.');
    expect(Subscriber::count())->toBe(1);
});

it('validates comments and newsletter subscriptions', function () {
    $user = User::factory()->create();
    $article = Article::factory()->create(['slug' => 'validation-story']);

    $this->actingAs($user)->post('/news/'.$article->slug.'/comments', ['body' => '   '])->assertSessionHasErrors('body');
    $this->actingAs($user)->post('/news/'.$article->slug.'/comments', ['body' => str_repeat('x', 1001)])->assertSessionHasErrors('body');
    $this->from('/')->post('/newsletter/subscribe', ['email' => 'not-an-email'])->assertSessionHasErrors('email');
});
