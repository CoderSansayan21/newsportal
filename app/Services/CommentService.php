<?php

namespace App\Services;

use App\Enums\CommentStatus;
use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CommentService
{
    public function create(Article $article, User $user, array $data): Comment
    {
        return DB::transaction(fn () => Comment::create([
            'article_id' => $article->id,
            'user_id' => $user->id,
            'body' => $data['body'],
            'status' => CommentStatus::Pending,
        ]));
    }
}
