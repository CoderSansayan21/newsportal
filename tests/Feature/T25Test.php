<?php

use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Subscriber;
use App\Models\User;
use App\Services\SettingService;
use Illuminate\Support\Facades\Cache;
use Inertia\Testing\AssertableInertia as Assert;

it('lets admins update allow-listed settings and shares the new site name', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->put('/admin/settings', [
        'site_name' => 'Updated Site',
        'contact_email' => 'hello@example.com',
        'unknown_key' => 'must not be stored',
    ])->assertRedirect();

    expect(Setting::where('key', 'site_name')->value('value'))->toBe('Updated Site')
        ->and(Setting::where('key', 'unknown_key')->exists())->toBeFalse();
    $this->get('/')->assertInertia(fn (Assert $page) => $page->where('site.name', 'Updated Site'));
});

it('protects settings from guests and non-admins and validates values', function () {
    $this->get('/admin/settings')->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())->get('/admin/settings')->assertForbidden();
    $this->actingAs(User::factory()->admin()->create())->put('/admin/settings', [
        'contact_email' => 'invalid',
        'facebook_url' => 'not-a-url',
        'google_analytics_id' => 'bad',
    ])->assertSessionHasErrors(['contact_email', 'facebook_url', 'google_analytics_id']);
});

it('shows only published pages and updates the cached footer list', function () {
    Cache::forget('site.settings');
    $published = Page::create(['title' => 'About', 'slug' => 'about-test', 'content' => '## Hello', 'is_published' => true]);
    $unpublished = Page::create(['title' => 'Hidden', 'slug' => 'hidden-test', 'content' => 'No', 'is_published' => false]);

    $this->get('/page/'.$published->slug)->assertInertia(fn (Assert $page) => $page->component('Public/Page')->where('page.title', 'About'));
    $this->get('/page/'.$unpublished->slug)->assertNotFound();
    $this->get('/page/missing')->assertNotFound();
    $this->actingAs(User::factory()->admin()->create())->delete('/admin/pages/'.$published->id)->assertRedirect();
    $this->get('/')->assertInertia(fn (Assert $page) => $page->where('pages', fn ($pages) => collect($pages)->where('slug', 'about-test')->isEmpty()));
});

it('creates pages with unique slugs and rejects invalid page input', function () {
    $admin = User::factory()->admin()->create();
    Page::create(['title' => 'Existing', 'slug' => 'same-slug', 'content' => 'Body', 'is_published' => true]);

    $this->actingAs($admin)->post('/admin/pages', ['title' => 'Another', 'slug' => 'same-slug', 'content' => 'Body', 'is_published' => true])->assertRedirect();
    expect(Page::where('slug', 'same-slug-2')->exists())->toBeTrue();
    $this->actingAs($admin)->post('/admin/pages', ['title' => '   ', 'slug' => 'x', 'content' => ''])->assertSessionHasErrors(['title', 'content']);
});

it('lists active faqs in position order and supports admin crud', function () {
    Faq::create(['question' => 'Later', 'answer' => 'B', 'sort_order' => 2, 'is_active' => true]);
    Faq::create(['question' => 'First', 'answer' => 'A', 'sort_order' => 1, 'is_active' => true]);
    Faq::create(['question' => 'Hidden', 'answer' => 'C', 'sort_order' => 0, 'is_active' => false]);

    $this->get('/faq')->assertInertia(fn (Assert $page) => $page->where('faqs.0.question', 'First')->where('faqs.1.question', 'Later')->missing('faqs.2'));
    $admin = User::factory()->admin()->create();
    $response = $this->actingAs($admin)->post('/admin/faqs', ['question' => 'New', 'answer' => 'Answer', 'sort_order' => 3, 'is_active' => true]);
    $response->assertRedirect();
    $this->assertDatabaseHas('faqs', ['question' => 'New']);
});

it('saves contact messages and silently ignores honeypot submissions', function () {
    $this->from('/contact')->post('/contact', ['name' => 'Reader', 'email' => 'reader@example.com', 'subject' => 'Hello', 'message' => 'This is a valid message.'])->assertRedirect('/contact');
    $this->assertDatabaseHas('contact_messages', ['email' => 'reader@example.com']);
    $count = ContactMessage::count();
    $this->post('/contact', ['name' => 'Bot', 'email' => 'bot@example.com', 'message' => 'This should not save.', 'website' => 'https://bot.test'])->assertRedirect();
    expect(ContactMessage::count())->toBe($count);
    $this->post('/contact', ['name' => 'X', 'email' => 'bad', 'message' => 'short'])->assertSessionHasErrors(['name', 'email', 'message']);
});

it('lets admins read and delete contact messages', function () {
    $message = ContactMessage::create(['name' => 'Reader', 'email' => 'reader@example.com', 'subject' => 'Hello', 'message' => 'A message']);
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get('/admin/messages/'.$message->id)->assertInertia(fn (Assert $page) => $page->component('Admin/Messages/Show')->where('message.is_read', true));
    $this->actingAs($admin)->delete('/admin/messages/'.$message->id)->assertRedirect();
    $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
});

it('searches, deletes, and exports subscribers safely', function () {
    Subscriber::create(['email' => '=formula@example.com']);
    Subscriber::create(['email' => 'reader@example.com']);
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get('/admin/subscribers?q=reader')->assertInertia(fn (Assert $page) => $page->where('subscribers.data.0.email', 'reader@example.com'));
    $response = $this->actingAs($admin)->get('/admin/subscribers/export');
    $response->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
    expect($response->streamedContent())->toContain("'=formula@example.com");
    $subscriber = Subscriber::where('email', 'reader@example.com')->first();
    $this->actingAs($admin)->delete('/admin/subscribers/'.$subscriber->id)->assertRedirect();
    $this->assertDatabaseMissing('subscribers', ['id' => $subscriber->id]);
});

it('falls back to the configured app name when the site name is empty', function () {
    Cache::forget('site.settings');
    app(SettingService::class)->set('site_name', '');

    $this->get('/')->assertInertia(fn (Assert $page) => $page->where('site.name', config('app.name')));
});
