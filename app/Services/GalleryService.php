<?php

namespace App\Services;

use App\Models\GalleryItem;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class GalleryService
{
    public function __construct(private ImageService $images) {}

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
