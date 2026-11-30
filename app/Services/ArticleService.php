<?php

namespace App\Services;

use App\Enums\ArticleStatus;
use App\Models\Article;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class ArticleService
{
    public function __construct(private ImageService $images) {}

    /**
     * Article + tags oru transaction la save. Slug collision na retry.
     *
     * @param  array<string, mixed>  $data  (validated data, `tag_ids` kooda)
     */
    public function create(array $data, ?UploadedFile $image = null): Article
    {
        $path = $image ? $this->images->store($image, 'articles') : null;

        try {
            return retry(
                3,
                fn () => DB::transaction(function () use ($data, $path) {
                    $article = Article::create([
                        ...$this->attributes($data),
                        'slug' => $this->uniqueSlug($data['title']),
                        'image' => $path,
                    ]);

                    $article->tags()->sync($data['tag_ids'] ?? []);

                    return $article;
                }),
                0,
                fn (Throwable $e) => $e instanceof UniqueConstraintViolationException,
            );
        } catch (Throwable $e) {
            $this->images->delete($path); // DB fail aanaa orphan file irukkaadhu
            throw $e;
        }
    }

    /** Slug update la maaraadhu (SEO URL stable ah irukkanum). */
    public function update(Article $article, array $data, ?UploadedFile $image = null): Article
    {
        $oldPath = $article->image;
        $newPath = $image ? $this->images->store($image, 'articles') : null;

        try {
            DB::transaction(function () use ($article, $data, $newPath) {
                $article->update([
                    ...$this->attributes($data),
                    ...($newPath ? ['image' => $newPath] : []),
                ]);

                $article->tags()->sync($data['tag_ids'] ?? []);
            });
        } catch (Throwable $e) {
            $this->images->delete($newPath);
            throw $e;
        }

        if ($newPath) {
            $this->images->delete($oldPath);
        }

        return $article->refresh();
    }

    public function delete(Article $article): void
    {
        $files = $article->images()->pluck('image')->push($article->image);

        $article->delete(); // FK cascade: tags pivot, comments, gallery rows

        $files->each(fn (?string $path) => $this->images->delete($path));
    }

    /** `base`, `base-2`, `base-3`... Oru query la taken slugs paathu next free slug. */
    public function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'article';

        $taken = Article::query()
            ->where('slug', $base)
            ->orWhere('slug', 'like', $base.'-%')
            ->pluck('slug')
            ->all();

        if (! in_array($base, $taken, true)) {
            return $base;
        }

        $n = 2;
        while (in_array("$base-$n", $taken, true)) {
            $n++;
        }

        return "$base-$n";
    }

    private function attributes(array $data): array
    {
        $isPublished = $data['status'] === ArticleStatus::Published->value;

        return [
            'category_id' => $data['category_id'],
            'author_id' => $data['author_id'],
            'title' => $data['title'],
            'excerpt' => $data['excerpt'] ?? null,
            'body' => $data['body'],
            'status' => $data['status'],
            'is_featured' => (bool) ($data['is_featured'] ?? false),
            'is_breaking' => (bool) ($data['is_breaking'] ?? false),
            'on_homepage' => (bool) ($data['on_homepage'] ?? true),
            // Published + date illa na ippove. Draft na null. Future date = scheduled.
            'published_at' => $isPublished ? ($data['published_at'] ?? now()) : null,
        ];
    }
}
