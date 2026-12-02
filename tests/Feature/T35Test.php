<?php

use App\Models\Article;
use App\Models\GalleryItem;
use App\Models\Video;
use Illuminate\Support\Facades\Cache;
use Inertia\Testing\AssertableInertia as Assert;

it('lists active videos newest first with pagination and published story links only', function () {
    $draft = Article::factory()->draft()->create(['title' => 'Hidden story']);
    $oldest = Video::create(['title' => 'Oldest', 'youtube_id' => 'oldest', 'is_active' => true]);
    foreach (range(1, 12) as $index) {
        Video::create(['title' => "Video $index", 'youtube_id' => "video-$index", 'is_active' => true]);
    }
    Video::create(['title' => 'Inactive', 'youtube_id' => 'inactive', 'is_active' => false]);
    $hidden = Video::create(['article_id' => $draft->id, 'title' => 'Hidden link', 'youtube_id' => 'hidden', 'is_active' => true]);

    $this->get('/videos')->assertInertia(fn (Assert $page) => $page
        ->where('videos.data.0.title', 'Hidden link')
        ->where('videos.data.0.article', null)
        ->has('videos.data', 12)
        ->where('videos.last_page', 2)
        ->where('seo.canonical', url('/videos'))
    );
    $this->get('/videos?page=2')->assertInertia(fn (Assert $page) => $page->where('videos.data.1.id', $oldest->id));
    $this->get('/videos?page=999')->assertInertia(fn (Assert $page) => $page->where('videos.current_page', 1)->where('videos.data.0.id', $hidden->id));

});

it('limits home videos to four and hides the section when empty', function () {
    $this->get('/')->assertInertia(fn (Assert $page) => $page->where('videos', []));

    foreach (range(1, 6) as $index) {
        Video::create(['title' => "Home video $index", 'youtube_id' => "home-$index", 'is_active' => true]);
    }

    $this->get('/')->assertInertia(fn (Assert $page) => $page->has('videos', 4));
});

it('lists and paginates public gallery images without unpublished article links', function () {
    $draft = Article::factory()->draft()->create(['title' => 'Hidden gallery story']);
    foreach (range(1, 25) as $index) {
        GalleryItem::create(['title' => "Photo $index", 'image' => "https://example.com/photo-$index.jpg"]);
    }
    GalleryItem::create(['article_id' => $draft->id, 'title' => 'Hidden photo', 'image' => 'https://example.com/hidden.jpg']);

    $this->get('/gallery')->assertInertia(fn (Assert $page) => $page
        ->has('items.data', 24)
        ->where('items.data.0.title', 'Hidden photo')
        ->where('items.data.0.article', null)
        ->where('items.last_page', 2)
        ->where('seo.canonical', url('/gallery'))
    );
    $this->get('/gallery?page=2')->assertInertia(fn (Assert $page) => $page->has('items.data', 2)->where('items.data.1.title', 'Photo 1'));
    $this->get('/gallery?page=999')->assertInertia(fn (Assert $page) => $page->where('items.current_page', 1));
});

it('returns a friendly empty gallery and includes media pages in the sitemap', function () {
    $this->get('/gallery')->assertInertia(fn (Assert $page) => $page->where('items.data', []));

    Cache::forget('seo.sitemap');
    $this->get('/sitemap.xml')->assertSee(route('videos.index'), false)->assertSee(route('gallery.index'), false);
});
