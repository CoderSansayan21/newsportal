<?php

namespace App\Services;

use App\Exceptions\TaxonomyInUseException;
use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CategoryService
{
    public function __construct(private UniqueSlugService $slugs) {}

    public function paginate(?string $search): LengthAwarePaginator
    {
        return Category::query()->withCount('articles')->when($search, fn ($q) => $q->where('name', 'like', '%'.addcslashes($search, '%_\\').'%'))->orderBy('name')->paginate(15)->withQueryString();
    }

    /** @return array<int, array<string, mixed>> */
    public function publicIndex(): array
    {
        return Category::query()
            ->active()
            ->withCount(['articles as published_articles_count' => fn ($query) => $query->published()])
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'description'])
            ->map(fn (Category $category): array => [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'published_articles_count' => (int) $category->published_articles_count,
            ])
            ->values()
            ->all();
    }

    public function create(array $data): Category
    {
        return $this->write(fn () => Category::create(['name' => trim($data['name']), 'slug' => $this->slugs->make($data['name'], Category::class, 'category'), 'description' => $data['description'] ?? null, 'is_active' => (bool) ($data['is_active'] ?? true)]));
    }

    public function update(Category $category, array $data): Category
    {
        return $this->write(function () use ($category, $data) {
            $category->update(['name' => trim($data['name']), 'slug' => $category->name === trim($data['name']) ? $category->slug : $this->slugs->make($data['name'], Category::class, 'category'), 'description' => $data['description'] ?? null, 'is_active' => (bool) ($data['is_active'] ?? false)]);

            return $category->refresh();
        });
    }

    public function delete(Category $category): void
    {
        $count = $category->articles()->count();
        if ($count > 0) {
            throw new TaxonomyInUseException("This category has {$count} articles, reassign them first");
        }
        try {
            DB::transaction(fn () => $category->delete());
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                throw new TaxonomyInUseException('This category is in use, reassign its articles first');
            } throw $e;
        }
        Cache::forget('public.categories');
        SitemapService::forget();
    }

    private function write(callable $callback): Category
    {
        try {
            $category = DB::transaction($callback);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['name' => 'That category name is already in use.']);
        }
        Cache::forget('public.categories');
        SitemapService::forget();

        return $category;
    }
}
