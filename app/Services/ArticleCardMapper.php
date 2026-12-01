<?php

namespace App\Services;

use App\Models\Article;

class ArticleCardMapper
{
    /**
     * @return array<string, mixed>
     */
    public function map(Article $article, bool $image = false): array
    {
        return [
            'id' => $article->id,
            'title' => $article->title,
            'slug' => $article->slug,
            'excerpt' => $article->excerpt,
            'thumb_url' => $article->thumb_url,
            'image_url' => $image ? $article->image_url : null,
            'category' => [
                'name' => $article->category->name,
                'slug' => $article->category->slug,
            ],
            'author' => $article->author?->name,
            'published_at' => $article->published_at?->toIso8601String(),
            'views' => $article->views,
        ];
    }
}
