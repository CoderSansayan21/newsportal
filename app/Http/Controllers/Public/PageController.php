<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function show(string $page): Response
    {
        $page = Page::query()->where('slug', $page)->where('is_published', true)->firstOrFail();

        return Inertia::render('Public/Page', [
            'page' => $page->only(['title', 'slug', 'content']),
        ]);
    }
}
