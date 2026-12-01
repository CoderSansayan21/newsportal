<?php

namespace App\Services;

use App\Models\Tag;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TagService
{
    public function __construct(private UniqueSlugService $slugs) {}

    public function paginate(?string $search): LengthAwarePaginator
    {
        return Tag::query()->withCount('articles')->when($search, fn ($q) => $q->where('name', 'like', '%'.addcslashes($search, '%_\\').'%'))->orderBy('name')->paginate(15)->withQueryString();
    }

    public function create(array $data): Tag
    {
        try {
            return DB::transaction(fn () => Tag::create(['name' => trim($data['name']), 'slug' => $this->slugs->make($data['name'], Tag::class, 'tag')]));
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['name' => 'That tag name is already in use.']);
        }
    }

    public function update(Tag $tag, array $data): Tag
    {
        try {
            $tag->update(['name' => trim($data['name']), 'slug' => $tag->name === trim($data['name']) ? $tag->slug : $this->slugs->make($data['name'], Tag::class, 'tag')]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['name' => 'That tag name is already in use.']);
        }

        return $tag->refresh();
    }

    public function delete(Tag $tag): void
    {
        DB::transaction(fn () => tap($tag, fn ($tag) => $tag->articles()->detach())->delete());
    }
}
