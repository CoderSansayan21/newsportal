<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\TaxonomyInUseException;
use App\Http\Controllers\Controller;
use App\Http\Requests\AuthorRequest;
use App\Models\Author;
use App\Services\AuthorService;
use App\Services\ImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AuthorController extends Controller
{
    public function __construct(private AuthorService $authors) {}

    public function index(Request $request): Response
    {
        return Inertia::render('Admin/Authors/Index', ['authors' => $this->authors->paginate($request->string('q')->trim()->toString()), 'filters' => $request->only('q')]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Authors/Create');
    }

    public function store(AuthorRequest $request): RedirectResponse
    {
        $this->authors->create($request->validated(), $request->file('photo'));

        return to_route('admin.authors.index')->with('success', 'Author created.');
    }

    public function edit(Author $author): Response
    {
        return Inertia::render('Admin/Authors/Edit', ['author' => [...$author->toArray(), 'photo_url' => ImageService::url($author->photo)]]);
    }

    public function update(AuthorRequest $request, Author $author): RedirectResponse
    {
        $this->authors->update($author, $request->validated(), $request->file('photo'), $request->boolean('remove_photo'));

        return to_route('admin.authors.index')->with('success', 'Author updated.');
    }

    public function destroy(Author $author): RedirectResponse
    {
        try {
            $this->authors->delete($author);

            return to_route('admin.authors.index')->with('success', 'Author deleted.');
        } catch (TaxonomyInUseException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function quick(AuthorRequest $request): JsonResponse
    {
        $author = $this->authors->create($request->validated(), null);

        return response()->json(['author' => $author->only('id', 'name')], 201);
    }
}
