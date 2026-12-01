<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Services\ContactService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Public/Contact');
    }

    public function store(ContactRequest $request, ContactService $contacts): RedirectResponse
    {
        $contacts->create($request->validated());

        return back()->with('success', 'Thanks for contacting us. We will be in touch soon.');
    }
}
