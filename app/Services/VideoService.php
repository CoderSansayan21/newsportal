<?php

namespace App\Services;

use App\Models\Video;
use App\Support\YouTubeId;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class VideoService
{
    /** @return LengthAwarePaginator<int, array<string, mixed>> */
    public function listing(int $perPage = 12): LengthAwarePaginator
    {
        $query = Video::query()
            ->active()
            ->with(['article' => fn ($query) => $query->published()->select(['id', 'title', 'slug'])])
            ->select(['id', 'article_id', 'title', 'youtube_id', 'created_at'])
            ->orderByDesc('created_at')
            ->orderByDesc('id');
        $page = max(1, (int) request()->query('page', 1));
        $videos = $query->paginate($perPage, ['*'], 'page', $page);

        if ($page > 1 && $videos->isEmpty()) {
            $videos = $query->paginate($perPage, ['*'], 'page', 1);
        }

        return $videos->through(fn (Video $video): array => $this->map($video));
    }

    /** @return array<int, array<string, mixed>> */
    public function latest(int $limit): array
    {
        return $this->listing($limit)->getCollection()->values()->all();
    }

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

    /** @return array<string, mixed> */
    private function map(Video $video): array
    {
        return [
            'id' => $video->id,
            'title' => $video->title,
            'youtube_id' => $video->youtube_id,
            'article' => $video->article ? [
                'title' => $video->article->title,
                'slug' => $video->article->slug,
            ] : null,
        ];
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
