<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\FaqService;
use Inertia\Inertia;
use Inertia\Response;

class FaqController extends Controller
{
    public function __invoke(FaqService $faqs): Response
    {
        return Inertia::render('Public/Faq', ['faqs' => $faqs->active()]);
    }
}
