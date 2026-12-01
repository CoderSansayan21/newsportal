<?php

namespace App\Services;

use App\Exceptions\TaxonomyInUseException;
use App\Models\Author;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class AuthorService
{
    public function __construct(private ImageService $images) {}

    public function paginate(?string $search): LengthAwarePaginator
    {
        return Author::query()->withCount('articles')->when($search, fn ($q) => $q->where('name', 'like', '%'.addcslashes($search, '%_\\').'%'))->orderBy('name')->paginate(15)->withQueryString();
    }

    public function create(array $data, ?UploadedFile $photo): Author
    {
        $path = $photo ? $this->images->store($photo, 'authors') : null;
        try {
            return DB::transaction(fn () => Author::create(['name' => trim($data['name']), 'bio' => $data['bio'] ?? null, 'photo' => $path]));
        } catch (\Throwable $e) {
            $this->images->delete($path);
            throw $e;
        }
    }

    public function update(Author $author, array $data, ?UploadedFile $photo, bool $remove): Author
    {
        $old = $author->photo;
        $path = $photo ? $this->images->store($photo, 'authors') : ($remove ? null : $old);

        try {
            DB::transaction(fn () => $author->update(['name' => trim($data['name']), 'bio' => $data['bio'] ?? null, 'photo' => $path]));
        } catch (\Throwable $e) {
            if ($photo) {
                $this->images->delete($path);
            }

            throw $e;
        }

        if ($photo || $remove) {
            $this->images->delete($old);
        }

        return $author->refresh();
    }

    public function delete(Author $author): void
    {
        $count = $author->articles()->count();
        if ($count > 0) {
            throw new TaxonomyInUseException("This author has {$count} articles, reassign them first");
        }

        try {
            $author->delete();
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                throw new TaxonomyInUseException('This author is in use, reassign its articles first');
            }

            throw $e;
        }

        $this->images->delete($author->photo);
    }
}
