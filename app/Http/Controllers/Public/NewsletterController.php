<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubscribeRequest;
use App\Services\NewsletterService;
use Illuminate\Http\RedirectResponse;

class NewsletterController extends Controller
{
    public function store(SubscribeRequest $request, NewsletterService $newsletter): RedirectResponse
    {
        $subscribed = $newsletter->subscribe($request->validated('email'));

        return back()->with('newsletter', $subscribed ? 'Thanks for subscribing.' : 'You are already subscribed.');
    }
}
