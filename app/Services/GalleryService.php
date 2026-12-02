<?php

namespace App\Services;

use App\Models\GalleryItem;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class GalleryService
{
    public function __construct(private ImageService $images) {}

    /** @return LengthAwarePaginator<int, array<string, mixed>> */
    public function listing(int $perPage = 24): LengthAwarePaginator
    {
        $query = GalleryItem::query()
            ->with(['article' => fn ($query) => $query->published()->select(['id', 'title', 'slug'])])
            ->select(['id', 'article_id', 'title', 'image', 'caption', 'created_at'])
            ->orderByDesc('created_at')
            ->orderByDesc('id');
        $page = max(1, (int) request()->query('page', 1));
        $items = $query->paginate($perPage, ['*'], 'page', $page);

        if ($page > 1 && $items->isEmpty()) {
            $items = $query->paginate($perPage, ['*'], 'page', 1);
        }

        return $items->through(fn (GalleryItem $item): array => $this->map($item));
    }

    /** @return array<string, mixed> */
    public function map(GalleryItem $item): array
    {
        return [
            'id' => $item->id,
            'title' => $item->title,
            'caption' => $item->caption,
            'image_url' => ImageService::url($item->image),
            'thumb_url' => ImageService::url($item->image, thumb: true),
            'article' => $item->article ? [
                'title' => $item->article->title,
                'slug' => $item->article->slug,
            ] : null,
        ];
    }

    public function create(array $data, UploadedFile $image): GalleryItem
    {
        $path = $this->images->store($image, 'gallery');

        try {
            return DB::transaction(fn () => GalleryItem::create([...$data, 'image' => $path]));
        } catch (\Throwable $exception) {
            $this->images->delete($path);
            throw $exception;
        }
    }

    public function update(GalleryItem $item, array $data, ?UploadedFile $image = null): GalleryItem
    {
        $old = $item->image;
        $path = $image ? $this->images->store($image, 'gallery') : (($data['remove_image'] ?? false) ? null : $old);
        DB::transaction(fn () => $item->update([...$data, 'image' => $path]));
        if ($old !== $path) {
            $this->images->delete($old);
        }

        return $item->refresh();
    }

    public function delete(GalleryItem $item): void
    {
        $path = $item->image;
        $item->delete();
        $this->images->delete($path);
    }
}
