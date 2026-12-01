<?php

namespace App\Services;

use App\Models\Article;
use App\Models\User;
use Illuminate\Support\Str;

class ArticleDetailsService
{
    public function __construct(private RelatedArticlesService $relatedArticles, private SettingService $settings) {}

    /**
     * @return array<string, mixed>
     */
    public function data(Article $article, ?User $user = null): array
    {
        $bodyText = trim((string) Str::of($article->body ?? '')
            ->stripTags()
            ->replaceMatches('/[#*_`>\[\]~!-]+/u', ' ')
            ->replaceMatches('/\s+/u', ' '));
        $description = trim((string) ($article->excerpt ?: Str::limit($bodyText, 160, '')));
        $wordCount = $bodyText === '' ? 0 : str_word_count($bodyText);

        return [
            'article' => [
                'id' => $article->id,
                'title' => $article->title,
                'slug' => $article->slug,
                'excerpt' => $article->excerpt,
                'body' => $article->body,
                'image_url' => $article->image_url,
                'category' => $article->category ? [
                    'name' => $article->category->name,
                    'slug' => $article->category->slug,
                ] : null,
                'author' => $article->author ? [
                    'name' => $article->author->name,
                    'bio' => $article->author->bio,
                    'photo_url' => ImageService::url($article->author->photo),
                ] : null,
                'tags' => $article->tags->map(fn ($tag): array => [
                    'id' => $tag->id,
                    'name' => $tag->name,
                ])->values()->all(),
                'gallery' => $article->images->map(fn ($image): array => [
                    'id' => $image->id,
                    'title' => $image->title,
                    'caption' => $image->caption,
                    'image_url' => ImageService::url($image->image),
                ])->values()->all(),
                'videos' => $article->videos->map(fn ($video): array => [
                    'id' => $video->id,
                    'title' => $video->title,
                    'youtube_id' => $video->youtube_id,
                ])->values()->all(),
                'published_at' => $article->published_at?->toIso8601String(),
                'reading_time' => max(1, (int) ceil($wordCount / 200)),
            ],
            'comments' => $article->comments->map(fn ($comment): array => [
                'id' => $comment->id,
                'author' => $comment->user->name,
                'body' => $comment->body,
                'created_at' => $comment->created_at?->toIso8601String(),
            ])->values()->all(),
            'comment_count' => $article->comments->count(),
            'isFavourited' => $user?->favourites()->whereKey($article->id)->exists() ?? false,
            'related' => $this->relatedArticles->for($article),
            'meta_description' => $description,
            'site_name' => $this->settings->site()['name'],
        ];
    }
}
