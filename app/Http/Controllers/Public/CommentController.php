<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\CommentRequest;
use App\Models\Article;
use App\Services\CommentService;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function store(CommentRequest $request, string $article, CommentService $comments): RedirectResponse
    {
        $article = Article::query()->published()->where('slug', $article)->firstOrFail();
        $comments->create($article, $request->user(), $request->validated());

        return back()->with('success', 'Your comment is awaiting approval.');
    }
}
