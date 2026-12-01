<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BannerRequest;
use App\Models\Banner;
use App\Services\BannerService;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class BannerController extends Controller
{
    public function __construct(private BannerService $banners) {}

    public function index(): Response
    {
        return Inertia::render('Admin/Banners/Index', ['banners' => Banner::query()->orderBy('position')->orderBy('sort_order')->paginate(20)->through(fn (Banner $banner) => [...$banner->toArray(), 'image_url' => ImageService::url($banner->image)])]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Banners/Create');
    }

    public function store(BannerRequest $request): RedirectResponse
    {
        $this->banners->create($request->validated(), $request->file('image'));

        return to_route('admin.banners.index')->with('success', 'Banner created.');
    }

    public function edit(Banner $banner): Response
    {
        return Inertia::render('Admin/Banners/Edit', ['banner' => [...$banner->toArray(), 'link_url' => $banner->link, 'image_url' => ImageService::url($banner->image)]]);
    }

    public function update(BannerRequest $request, Banner $banner): RedirectResponse
    {
        $this->banners->update($banner, $request->validated(), $request->file('image'));

        return to_route('admin.banners.index')->with('success', 'Banner updated.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $this->banners->delete($banner);

        return to_route('admin.banners.index')->with('success', 'Banner deleted.');
    }
}
