<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CommentModerationRequest;
use App\Models\Comment;
use App\Services\CommentModerationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CommentController extends Controller
{
    public function index(Request $request, CommentModerationService $comments): Response
    {
        $filters = ['q' => $request->string('q')->toString(), 'status' => $request->input('status', 'pending')];

        return Inertia::render('Admin/Comments/Index', ['comments' => $comments->index($filters), 'filters' => $filters]);
    }

    public function approve(Comment $comment, CommentModerationService $comments): RedirectResponse
    {
        $comments->approve($comment);

        return back()->with('success', 'Comment approved.');
    }

    public function reject(Comment $comment, CommentModerationService $comments): RedirectResponse
    {
        $comments->reject($comment);

        return back()->with('success', 'Comment rejected.');
    }

    public function destroy(Comment $comment, CommentModerationService $comments): RedirectResponse
    {
        $comments->delete($comment);

        return back()->with('success', 'Comment deleted.');
    }

    public function bulk(CommentModerationRequest $request, CommentModerationService $comments): RedirectResponse
    {
        $comments->bulk($request->validated('ids'), $request->validated('action'));

        return back()->with('success', 'Comments updated.');
    }
}
