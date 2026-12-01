<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PageRequest;
use App\Models\Page;
use App\Services\PageService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function __construct(private PageService $pages) {}

    public function index(): Response
    {
        return Inertia::render('Admin/Pages/Index', ['pages' => Page::query()->latest()->paginate(15)]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Pages/Create');
    }

    public function store(PageRequest $request): RedirectResponse
    {
        $this->pages->create($request->validated());

        return to_route('admin.pages.index')->with('success', 'Page created.');
    }

    public function edit(Page $page): Response
    {
        return Inertia::render('Admin/Pages/Edit', ['page' => $page]);
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $this->pages->update($page, $request->validated());

        return to_route('admin.pages.index')->with('success', 'Page updated.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $this->pages->delete($page);

        return to_route('admin.pages.index')->with('success', 'Page deleted.');
    }
}
