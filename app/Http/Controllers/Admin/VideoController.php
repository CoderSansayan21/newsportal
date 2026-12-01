<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\VideoRequest;
use App\Models\Article;
use App\Models\Video;
use App\Services\VideoService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class VideoController extends Controller
{
    public function __construct(private VideoService $videos) {}

    public function index(): Response
    {
        return Inertia::render('Admin/Videos/Index', ['videos' => Video::with('article:id,title')->latest()->paginate(20)]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Videos/Create', ['articles' => Article::orderBy('title')->get(['id', 'title'])]);
    }

    public function store(VideoRequest $request): RedirectResponse
    {
        $this->videos->create($request->validated());

        return to_route('admin.videos.index')->with('success', 'Video created.');
    }

    public function edit(Video $video): Response
    {
        return Inertia::render('Admin/Videos/Edit', ['video' => [...$video->toArray(), 'youtube' => $video->youtube_id], 'articles' => Article::orderBy('title')->get(['id', 'title'])]);
    }

    public function update(VideoRequest $request, Video $video): RedirectResponse
    {
        $this->videos->update($video, $request->validated());

        return to_route('admin.videos.index')->with('success', 'Video updated.');
    }

    public function destroy(Video $video): RedirectResponse
    {
        $this->videos->delete($video);

        return to_route('admin.videos.index')->with('success', 'Video deleted.');
    }
}
