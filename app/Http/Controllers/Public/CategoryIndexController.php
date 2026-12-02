<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\CategoryService;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CategoryIndexController extends Controller
{
    public function __invoke(Request $request, CategoryService $categories, SeoService $seo): Response
    {
        return Inertia::render('Public/Categories', [
            'categories' => $categories->publicIndex(),
            'seo' => $seo->page($request, 'Categories', 'Browse all active news categories.'),
        ]);
    }
}
