<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\GalleryService;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GalleryIndexController extends Controller
{
    public function __invoke(Request $request, GalleryService $gallery, SeoService $seo): Response
    {
        return Inertia::render('Public/Gallery', [
            'items' => $gallery->listing(),
            'seo' => $seo->page($request, 'Gallery', 'Browse the latest photos from the site.'),
        ]);
    }
}
