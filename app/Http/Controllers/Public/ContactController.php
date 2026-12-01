<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Services\ContactService;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    public function create(Request $request, SeoService $seo): Response
    {
        return Inertia::render('Public/Contact', ['seo' => $seo->page($request, 'Contact', 'Contact us with your questions, feedback, or news tips.')]);
    }

    public function store(ContactRequest $request, ContactService $contacts): RedirectResponse
    {
        $contacts->create($request->validated());

        return back()->with('success', 'Thanks for contacting us. We will be in touch soon.');
    }
}
