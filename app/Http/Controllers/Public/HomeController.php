<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\HomePageService;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(Request $request, HomePageService $home, SeoService $seo): Response
    {
        return Inertia::render('Public/Home', [...$home->data(), 'seo' => $seo->home($request)]);
    }
}
