<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\ArticleController as PublicArticleController;
use App\Http\Controllers\Public\CommentController;
use App\Http\Controllers\Public\FavouriteController;
use App\Http\Controllers\Public\FavouriteIndexController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ListingController;
use App\Http\Controllers\Public\NewsletterController;
use App\Http\Controllers\Public\SearchController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/news/{article:slug}', [PublicArticleController::class, 'show'])->name('news.show');
Route::get('/latest', [ListingController::class, 'latest'])->name('latest');
Route::get('/category/{category:slug}', [ListingController::class, 'category'])->name('category.show');
Route::get('/breaking', [ListingController::class, 'breaking'])->name('breaking');
Route::get('/trending', [ListingController::class, 'trending'])->name('trending');
Route::get('/search', SearchController::class)->middleware('throttle:60,1')->name('search');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'store'])->middleware('throttle:5,1')->name('newsletter.subscribe');

Route::post('/news/{article:slug}/comments', [CommentController::class, 'store'])
    ->middleware(['auth', 'throttle:10,1'])->name('news.comments.store');
Route::post('/news/{article:slug}/favourite', [FavouriteController::class, 'store'])
    ->middleware('auth')->name('news.favourite');

// Login-ku apram: admin -> admin panel, matha users -> public site
Route::get('/dashboard', fn (Request $request) => $request->user()->isAdmin()
    ? to_route('admin.dashboard')
    : to_route('home'))->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/account/favourites', FavouriteIndexController::class)->name('account.favourites');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('articles', ArticleController::class)->except('show');
});

require __DIR__.'/auth.php';
