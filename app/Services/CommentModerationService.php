<?php

namespace App\Services;

use App\Enums\CommentStatus;
use App\Models\Comment;
use Illuminate\Support\Facades\DB;

class CommentModerationService
{
    public function index(array $filters): mixed
    {
        return Comment::query()
            ->with(['user:id,name', 'article:id,title,slug'])
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['q'] ?? null, fn ($query, $term) => $query->where(function ($query) use ($term) {
                $query->where('body', 'like', '%'.addcslashes($term, '%_\\').'%')
                    ->orWhereHas('user', fn ($user) => $user
                        ->where('name', 'like', '%'.addcslashes($term, '%_\\').'%')
                        ->orWhere('email', 'like', '%'.addcslashes($term, '%_\\').'%'));
            }))
            ->latest()
            ->paginate(20)
            ->withQueryString();
    }

    public function approve(Comment $comment): Comment
    {
        $comment->update(['status' => CommentStatus::Approved]);

        return $comment->refresh();
    }

    public function reject(Comment $comment): void
    {
        $comment->delete();
    }

    public function delete(Comment $comment): void
    {
        $comment->delete();
    }

    /** @param array<int, int> $ids */
    public function bulk(array $ids, string $action): void
    {
        DB::transaction(function () use ($ids, $action): void {
            $query = Comment::query()->whereKey($ids);

            if ($action === 'approve') {
                $query->update(['status' => CommentStatus::Approved->value]);
            } else {
                $query->delete();
            }
        });
    }
}
