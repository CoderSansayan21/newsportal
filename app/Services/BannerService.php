<?php

namespace App\Services;

use App\Models\Banner;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class BannerService
{
    public function __construct(private ImageService $images) {}

    public function create(array $data, UploadedFile $image): Banner
    {
        $path = $this->images->store($image, 'banners');

        try {
            return DB::transaction(fn () => Banner::create($this->attributes($data, $path)));
        } catch (\Throwable $exception) {
            $this->images->delete($path);
            throw $exception;
        }
    }

    public function update(Banner $banner, array $data, ?UploadedFile $image = null): Banner
    {
        $old = $banner->image;
        $path = $image ? $this->images->store($image, 'banners') : (($data['remove_image'] ?? false) ? null : $old);

        try {
            DB::transaction(fn () => $banner->update($this->attributes($data, $path)));
        } catch (\Throwable $exception) {
            if ($image) {
                $this->images->delete($path);
            }
            throw $exception;
        }

        if ($old !== $path) {
            $this->images->delete($old);
        }

        return $banner->refresh();
    }

    public function delete(Banner $banner): void
    {
        $path = $banner->image;
        $banner->delete();
        $this->images->delete($path);
    }

    private function attributes(array $data, string $image): array
    {
        return [
            'title' => $data['title'] ?? null,
            'image' => $image,
            'link' => $data['link_url'] ?? null,
            'position' => $data['position'],
            'is_active' => (bool) ($data['is_active'] ?? false),
            'starts_at' => $data['starts_at'] ?? null,
            'ends_at' => $data['ends_at'] ?? null,
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ];
    }
}
