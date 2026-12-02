<?php

use App\Enums\CommentStatus;
use App\Enums\Role;
use App\Models\Article;
use App\Models\Banner;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\GalleryItem;
use App\Models\Subscriber;
use App\Models\User;
use App\Models\Video;
use App\Support\YouTubeId;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

function adminUser(): User
{
    return User::factory()->admin()->create();
}

it('protects every T26 admin area for guests and normal users', function () {
    $paths = ['/admin/comments', '/admin/users', '/admin/banners', '/admin/videos', '/admin/gallery'];
    foreach ($paths as $path) {
        $this->get($path)->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create(['is_active' => true]))->get($path)->assertForbidden();
        auth()->logout();
    }
});

it('moderates comments with filters, idempotent actions, and bulk operations', function () {
    $admin = adminUser();
    $user = User::factory()->create(['name' => 'Comment Author']);
    $article = Article::factory()->create(['title' => 'Moderated story']);
    $pending = Comment::factory()->pending()->create(['article_id' => $article->id, 'user_id' => $user->id, 'body' => 'Needs review']);
    $approved = Comment::factory()->create(['article_id' => $article->id, 'user_id' => $user->id, 'body' => 'Already approved']);

    $this->actingAs($admin)->get('/admin/comments?q=Needs')->assertInertia(fn (Assert $page) => $page->where('comments.data.0.id', $pending->id));
    $this->actingAs($admin)->post('/admin/comments/'.$pending->id.'/approve')->assertRedirect();
    $this->actingAs($admin)->post('/admin/comments/'.$pending->id.'/approve')->assertRedirect();
    expect($pending->refresh()->status)->toBe(CommentStatus::Approved);
    $this->actingAs($admin)->post('/admin/comments/bulk', ['ids' => [$approved->id], 'action' => 'delete'])->assertRedirect();
    $this->assertDatabaseMissing('comments', ['id' => $approved->id]);
});

it('rejects comments without exposing them publicly', function () {
    $admin = adminUser();
    $article = Article::factory()->create(['slug' => 'moderated-public-story']);
    $comment = Comment::factory()->pending()->create(['article_id' => $article->id]);

    $this->actingAs($admin)->post('/admin/comments/'.$comment->id.'/reject')->assertRedirect();
    $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    $this->get('/news/'.$article->slug)->assertInertia(fn (Assert $page) => $page->where('comment_count', 0));
});

it('enforces user management safety and cascades user data', function () {
    $admin = adminUser();
    $otherAdmin = adminUser();
    $user = User::factory()->create();
    $article = Article::factory()->create();
    Comment::factory()->create(['user_id' => $user->id, 'article_id' => $article->id]);
    $user->favourites()->attach($article);

    $this->actingAs($admin)->put('/admin/users/'.$user->id, ['role' => 'admin', 'is_active' => false])->assertRedirect();
    expect($user->refresh()->role)->toBe(Role::Admin)->and($user->is_active)->toBeFalse();
    $this->actingAs($admin)->delete('/admin/users/'.$admin->id)->assertStatus(422);
    $this->actingAs($admin)->put('/admin/users/'.$otherAdmin->id, ['role' => 'user', 'is_active' => true])->assertRedirect();
    $this->actingAs($otherAdmin)->put('/admin/users/'.$otherAdmin->id, ['role' => 'user', 'is_active' => true])->assertRedirect();
    $this->actingAs($admin)->delete('/admin/users/'.$user->id)->assertRedirect();
    $this->assertDatabaseMissing('users', ['id' => $user->id]);
    $this->assertDatabaseMissing('comments', ['user_id' => $user->id]);
    expect(DB::table('favourites')->where('user_id', $user->id)->exists())->toBeFalse();
});

it('protects the last active administrator and blocks an existing inactive session', function () {
    $admin = adminUser();
    $this->actingAs($admin)->put('/admin/users/'.$admin->id, ['role' => 'user', 'is_active' => true])->assertStatus(422);
    $this->actingAs($admin)->put('/admin/users/'.$admin->id, ['role' => 'admin', 'is_active' => false])->assertStatus(422);
    $user = User::factory()->create(['is_active' => false]);
    $this->actingAs($user)->get('/dashboard')->assertRedirect(route('login'));
});

it('supports banner CRUD, active windows, and image cleanup', function () {
    Storage::fake('public');
    $admin = adminUser();
    Carbon::setTestNow('2026-01-10 12:00:00');
    $image = UploadedFile::fake()->image('banner.jpg', 1200, 300);

    $this->actingAs($admin)->post('/admin/banners', ['title' => 'Sale', 'image' => $image, 'link_url' => 'https://example.com', 'position' => 'top', 'is_active' => true, 'starts_at' => '2026-01-01 00:00', 'ends_at' => '2026-01-20 00:00', 'sort_order' => 1])->assertRedirect();
    $banner = Banner::first();
    expect(Banner::active()->count())->toBe(1);
    $this->get('/')->assertInertia(fn (Assert $page) => $page->where('banners.top.0.title', 'Sale'));
    $this->actingAs($admin)->delete('/admin/banners/'.$banner->id)->assertRedirect();
    expect(Storage::disk('public')->allFiles())->toBeEmpty();
    Carbon::setTestNow();
});

it('parses only supported YouTube URL forms', function (string $value, ?string $expected) {
    expect(YouTubeId::parse($value))->toBe($expected);
})->with([
    'watch' => ['https://www.youtube.com/watch?v=abc12345678', 'abc12345678'],
    'short' => ['https://youtu.be/abc12345678', 'abc12345678'],
    'embed' => ['https://www.youtube.com/embed/abc12345678', 'abc12345678'],
    'shorts' => ['https://youtube.com/shorts/abc12345678', 'abc12345678'],
    'id' => ['abc12345678', 'abc12345678'],
    'invalid host' => ['https://example.com/watch?v=abc12345678', null],
    'invalid length' => ['https://youtu.be/short', null],
    'missing query' => ['https://youtube.com/watch?x=abc12345678', null],
]);

it('creates videos, rejects invalid ids, and nulls article links', function () {
    $admin = adminUser();
    $article = Article::factory()->create();
    $this->actingAs($admin)->post('/admin/videos', ['title' => 'Video', 'youtube' => 'https://youtu.be/abc12345678', 'article_id' => $article->id, 'is_active' => true])->assertRedirect();
    $video = Video::first();
    expect($video->youtube_id)->toBe('abc12345678');
    $this->actingAs($admin)->post('/admin/videos', ['title' => 'Bad', 'youtube' => 'https://example.com/not-youtube'])->assertSessionHasErrors('youtube');
    $article->delete();
    expect($video->refresh()->article_id)->toBeNull();
});

it('uploads and removes gallery images', function () {
    Storage::fake('public');
    $admin = adminUser();
    $this->actingAs($admin)->post('/admin/gallery', ['image' => UploadedFile::fake()->image('gallery.jpg', 800, 600), 'caption' => 'Caption', 'sort_order' => 1])->assertRedirect();
    $item = GalleryItem::first();
    expect(Storage::disk('public')->allFiles())->not->toBeEmpty();
    $this->actingAs($admin)->delete('/admin/gallery/'.$item->id)->assertRedirect();
    expect(Storage::disk('public')->allFiles())->toBeEmpty();
});

it('returns cached dashboard stats without relationship fanout', function () {
    Cache::forget('admin.dashboard');
    Article::factory()->count(2)->create(['views' => 10]);
    Article::factory()->draft()->create();
    Comment::factory()->pending()->create(['article_id' => Article::first()->id]);
    Subscriber::create(['email' => 'stats@example.com']);
    ContactMessage::create(['name' => 'Reader', 'email' => 'reader@example.com', 'message' => 'A message']);

    Article::factory()->create(['id' => 100, 'views' => 30]);
    Article::factory()->create(['id' => 200, 'views' => 20]);

    $assertLists = fn (Assert $page) => $page
        ->where('stats.articles', 5)
        ->where('stats.drafts', 1)
        ->where('stats.views', 70)
        ->where('stats.pending_comments', 1)
        ->where('stats.subscribers', 1)
        ->where('stats.unread_messages', 1)
        ->where('topArticles', fn ($articles) => array_is_list($articles->all()))
        ->where('recentComments', fn ($comments) => array_is_list($comments->all()))
        ->where('recentMessages', fn ($messages) => array_is_list($messages->all()));

    $this->actingAs(adminUser())->get('/admin')->assertInertia($assertLists);
    $this->get('/admin')->assertInertia($assertLists);
});
