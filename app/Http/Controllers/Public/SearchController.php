<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\SearchService;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SearchController extends Controller
{
    public function __invoke(Request $request, SearchService $search, SeoService $seo): Response
    {
        return Inertia::render('Public/Search', [...$search->search($request->string('q')->toString()), 'seo' => $seo->page($request, 'Search', 'Search published news from the site.', ['robots' => 'noindex,follow'])]);
    }
}
