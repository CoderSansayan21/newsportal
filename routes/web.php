<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SubscriberController as AdminSubscriberController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\ArticleController as PublicArticleController;
use App\Http\Controllers\Public\CategoryIndexController;
use App\Http\Controllers\Public\CommentController;
use App\Http\Controllers\Public\ContactController;
use App\Http\Controllers\Public\FaqController;
use App\Http\Controllers\Public\FavouriteController;
use App\Http\Controllers\Public\FavouriteIndexController;
use App\Http\Controllers\Public\GalleryIndexController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ListingController;
use App\Http\Controllers\Public\NewsletterController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\SearchController;
use App\Http\Controllers\Public\VideoIndexController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');
Route::get('/feed.xml', FeedController::class)->name('feed');
Route::get('/news/{article:slug}', [PublicArticleController::class, 'show'])->name('news.show');
Route::get('/latest', [ListingController::class, 'latest'])->name('latest');
Route::get('/category/{category:slug}', [ListingController::class, 'category'])->name('category.show');
Route::get('/breaking', [ListingController::class, 'breaking'])->name('breaking');
Route::get('/trending', [ListingController::class, 'trending'])->name('trending');
Route::get('/videos', VideoIndexController::class)->name('videos.index');
Route::get('/gallery', GalleryIndexController::class)->name('gallery.index');
Route::get('/categories', CategoryIndexController::class)->name('categories.index');
Route::get('/search', SearchController::class)->middleware('throttle:search')->name('search');
Route::get('/page/{page:slug}', [PageController::class, 'show'])->name('page.show');
Route::get('/faq', FaqController::class)->name('faq');
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'store'])->middleware('throttle:newsletter')->name('newsletter.subscribe');

Route::post('/news/{article:slug}/comments', [CommentController::class, 'store'])
    ->middleware(['auth', 'throttle:comment'])->name('news.comments.store');
Route::post('/news/{article:slug}/favourite', [FavouriteController::class, 'store'])
    ->middleware(['auth', 'throttle:favourites'])->name('news.favourite');

// Login-ku apram: admin -> admin panel, matha users -> public site
Route::get('/dashboard', DashboardRedirectController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/account/favourites', FavouriteIndexController::class)->name('account.favourites');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->middleware('throttle:profile')->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->middleware('throttle:profile')->name('profile.destroy');
});

Route::middleware(['auth', 'admin', 'throttle:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('articles', ArticleController::class)->except('show');
    Route::post('categories/quick', [CategoryController::class, 'quick'])->name('categories.quick');
    Route::resource('categories', CategoryController::class)->except('show');
    Route::post('tags/quick', [TagController::class, 'quick'])->name('tags.quick');
    Route::resource('tags', TagController::class)->except('show');
    Route::post('authors/quick', [AuthorController::class, 'quick'])->name('authors.quick');
    Route::resource('authors', AuthorController::class)->except('show');
    Route::get('comments', [AdminCommentController::class, 'index'])->name('comments.index');
    Route::post('comments/bulk', [AdminCommentController::class, 'bulk'])->name('comments.bulk');
    Route::post('comments/{comment}/approve', [AdminCommentController::class, 'approve'])->name('comments.approve');
    Route::post('comments/{comment}/reject', [AdminCommentController::class, 'reject'])->name('comments.reject');
    Route::delete('comments/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');
    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
    Route::put('users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::resource('banners', BannerController::class)->except('show');
    Route::resource('videos', VideoController::class)->except('show');
    Route::resource('gallery', GalleryController::class)->except('show');
    Route::resource('pages', AdminPageController::class)->except('show');
    Route::resource('faqs', AdminFaqController::class)->except('show');
    Route::get('messages', [ContactMessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [ContactMessageController::class, 'show'])->name('messages.show');
    Route::delete('messages/{message}', [ContactMessageController::class, 'destroy'])->name('messages.destroy');
    Route::get('subscribers', [AdminSubscriberController::class, 'index'])->name('subscribers.index');
    Route::get('subscribers/export', [AdminSubscriberController::class, 'export'])->name('subscribers.export');
    Route::delete('subscribers/{subscriber}', [AdminSubscriberController::class, 'destroy'])->name('subscribers.destroy');
    Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});

require __DIR__.'/auth.php';
