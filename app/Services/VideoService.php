<?php

namespace App\Services;

use App\Models\Video;
use App\Support\YouTubeId;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class VideoService
{
    public function create(array $data): Video
    {
        return DB::transaction(fn () => Video::create($this->attributes($data)));
    }

    public function update(Video $video, array $data): Video
    {
        DB::transaction(fn () => $video->update($this->attributes($data)));

        return $video->refresh();
    }

    public function delete(Video $video): void
    {
        $video->delete();
    }

    private function attributes(array $data): array
    {
        $youtubeId = YouTubeId::parse($data['youtube'] ?? '');

        if (! $youtubeId) {
            throw new InvalidArgumentException('Enter a valid YouTube URL or video ID.');
        }

        return [
            'article_id' => $data['article_id'] ?? null,
            'title' => $data['title'],
            'youtube_id' => $youtubeId,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ];
    }
}
