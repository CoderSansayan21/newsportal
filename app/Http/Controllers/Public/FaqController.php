<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\FaqService;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FaqController extends Controller
{
    public function __invoke(Request $request, FaqService $faqs, SeoService $seo): Response
    {
        return Inertia::render('Public/Faq', ['faqs' => $faqs->active(), 'seo' => $seo->page($request, 'FAQ', 'Answers to common questions about the site.')]);
    }
}
