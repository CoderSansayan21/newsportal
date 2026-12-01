<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GalleryRequest;
use App\Models\Article;
use App\Models\GalleryItem;
use App\Services\GalleryService;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class GalleryController extends Controller
{
    public function __construct(private GalleryService $gallery) {}

    public function index(): Response
    {
        return Inertia::render('Admin/Gallery/Index', ['items' => GalleryItem::with('article:id,title')->orderBy('sort_order')->latest()->paginate(20)->through(fn (GalleryItem $item) => [...$item->toArray(), 'image_url' => ImageService::url($item->image, thumb: true)])]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Gallery/Create', ['articles' => Article::orderBy('title')->get(['id', 'title'])]);
    }

    public function store(GalleryRequest $request): RedirectResponse
    {
        $this->gallery->create($request->validated(), $request->file('image'));

        return to_route('admin.gallery.index')->with('success', 'Gallery item created.');
    }

    public function edit(GalleryItem $gallery): Response
    {
        return Inertia::render('Admin/Gallery/Edit', ['item' => [...$gallery->toArray(), 'image_url' => ImageService::url($gallery->image, thumb: true)], 'articles' => Article::orderBy('title')->get(['id', 'title'])]);
    }

    public function update(GalleryRequest $request, GalleryItem $gallery): RedirectResponse
    {
        $this->gallery->update($gallery, $request->validated(), $request->file('image'));

        return to_route('admin.gallery.index')->with('success', 'Gallery item updated.');
    }

    public function destroy(GalleryItem $gallery): RedirectResponse
    {
        $this->gallery->delete($gallery);

        return to_route('admin.gallery.index')->with('success', 'Gallery item deleted.');
    }
}
