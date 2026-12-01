<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Services\FavouriteService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FavouriteController extends Controller
{
    public function store(Request $request, string $article, FavouriteService $favourites): RedirectResponse
    {
        $article = Article::query()->published()->where('slug', $article)->firstOrFail();
        $favourites->toggle($article, $request->user());

        return back();
    }
}
