<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\FavouriteService;
use Inertia\Inertia;
use Inertia\Response;

class FavouriteIndexController extends Controller
{
    public function __invoke(FavouriteService $favourites): Response
    {
        return Inertia::render('Account/Favourites', $favourites->list(auth()->user()));
    }
}
