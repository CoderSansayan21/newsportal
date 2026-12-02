<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\SeoService;
use App\Services\VideoService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class VideoIndexController extends Controller
{
    public function __invoke(Request $request, VideoService $videos, SeoService $seo): Response
    {
        return Inertia::render('Public/Videos', [
            'videos' => $videos->listing(),
            'seo' => $seo->page($request, 'Videos', 'Watch the latest videos from the site.'),
        ]);
    }
}
