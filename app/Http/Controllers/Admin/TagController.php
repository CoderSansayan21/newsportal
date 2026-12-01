<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TagRequest;
use App\Models\Tag;
use App\Services\TagService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TagController extends Controller
{
    public function __construct(private TagService $tags) {}

    public function index(Request $request): Response
    {
        return Inertia::render('Admin/Tags/Index', ['tags' => $this->tags->paginate($request->string('q')->trim()->toString()), 'filters' => $request->only('q')]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Tags/Create');
    }

    public function store(TagRequest $request): RedirectResponse
    {
        $this->tags->create($request->validated());

        return to_route('admin.tags.index')->with('success', 'Tag created.');
    }

    public function edit(Tag $tag): Response
    {
        return Inertia::render('Admin/Tags/Edit', ['tag' => $tag]);
    }

    public function update(TagRequest $request, Tag $tag): RedirectResponse
    {
        $this->tags->update($tag, $request->validated());

        return to_route('admin.tags.index')->with('success', 'Tag updated.');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        $this->tags->delete($tag);

        return to_route('admin.tags.index')->with('success', 'Tag deleted.');
    }

    public function quick(TagRequest $request): JsonResponse
    {
        $tag = $this->tags->create($request->validated());

        return response()->json(['tag' => $tag->only('id', 'name')], 201);
    }
}
